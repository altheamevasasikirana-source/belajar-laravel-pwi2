using System;
using System.Collections;
using System.Collections.Generic;
using System.Text;
using UnityEngine;
using UnityEngine.Networking;

namespace PlugIt.Api
{
    public class PlugitApiClient : MonoBehaviour
    {
        private const string TokenPrefsKey = "PLUGIT_API_TOKEN";
        private const string UserPrefsKey = "PLUGIT_USER_JSON";
        private const string OfflineScansPrefsKey = "PLUGIT_OFFLINE_SCANS";
        private const string CachedCasesPrefsKey = "PLUGIT_CACHED_CASES";

        [Header("Konfigurasi Server Laravel")]
        [Tooltip("Lokal: http://127.0.0.1:8000/api/plugit | VPS: https://kelompok23.202.10.47.91.sslip.io/api/plugit")]
        public string baseUrl = "http://127.0.0.1:8000/api/plugit";

        public string AuthToken { get; private set; }
        public UserData CurrentUser { get; private set; }

        public bool IsLoggedIn => !string.IsNullOrEmpty(AuthToken);

        // Mencatat marker yang sudah di-scan pada sesi aplikasi saat ini (1x per halaman per sesi)
        private readonly HashSet<string> _scannedThisSession = new HashSet<string>();
        private readonly Dictionary<string, CaseItem> _caseCacheByMarker = new Dictionary<string, CaseItem>();
        private bool _isFlushingOffline;

        private void Awake()
        {
            AuthToken = PlayerPrefs.GetString(TokenPrefsKey, string.Empty);
            string userJson = PlayerPrefs.GetString(UserPrefsKey, string.Empty);
            if (!string.IsNullOrEmpty(userJson))
            {
                CurrentUser = JsonUtility.FromJson<UserData>(userJson);
            }

            LoadCachedCases();
        }

        private void Start()
        {
            if (IsLoggedIn)
            {
                FlushOfflineScans();
            }
        }

        private void OnApplicationFocus(bool hasFocus)
        {
            if (hasFocus && IsLoggedIn)
            {
                FlushOfflineScans();
            }
        }

        /// <summary>
        /// Login cepat: pemain cukup mengisi nama. Server membuat username pemain_xxxxxxxx otomatis
        /// dan token disimpan di HP agar tidak perlu login ulang.
        /// </summary>
        public void QuickRegister(string playerName, Action<AuthData> onSuccess, Action<string> onError)
        {
            var payload = new QuickRegisterRequest { name = playerName };

            StartCoroutine(SendJsonRequest(
                $"{baseUrl}/quick-register",
                "POST",
                JsonUtility.ToJson(payload),
                false,
                json =>
                {
                    var res = JsonUtility.FromJson<AuthResponse>(json);
                    if (res != null && res.success && res.data != null)
                    {
                        SaveSession(res.data);
                        FlushOfflineScans();
                        onSuccess?.Invoke(res.data);
                    }
                    else
                    {
                        onError?.Invoke(res != null ? res.message : "Gagal membuat akun pemain.");
                    }
                },
                (err, _) => onError?.Invoke(err)
            ));
        }

        /// <summary>
        /// Mengambil teks Informasi untuk marker Vuforia tertentu dari server (fallback ke cache lokal jika offline).
        /// </summary>
        public void GetCaseByMarker(string markerName, Action<CaseItem> onSuccess, Action<string> onError)
        {
            if (string.IsNullOrWhiteSpace(markerName))
            {
                onError?.Invoke("Nama marker kosong.");
                return;
            }

            string escaped = UnityWebRequest.EscapeURL(markerName);
            StartCoroutine(SendJsonRequest(
                $"{baseUrl}/cases/{escaped}",
                "GET",
                null,
                false,
                json =>
                {
                    var res = JsonUtility.FromJson<CaseSingleResponse>(json);
                    if (res != null && res.success && res.data != null)
                    {
                        if (!string.IsNullOrEmpty(res.data.marker_name))
                        {
                            _caseCacheByMarker[res.data.marker_name] = res.data;
                            SaveCachedCases();
                        }
                        onSuccess?.Invoke(res.data);
                    }
                    else
                    {
                        onError?.Invoke(res != null ? res.message : "Halaman buku tidak ditemukan.");
                    }
                },
                (err, isNetworkError) =>
                {
                    if (isNetworkError && _caseCacheByMarker.TryGetValue(markerName, out var cached))
                    {
                        onSuccess?.Invoke(cached);
                        return;
                    }
                    onError?.Invoke(err);
                }
            ));
        }

        /// <summary>
        /// Ambil semua halaman buku aktif dan simpan di cache lokal.
        /// </summary>
        public void GetCases(Action<CaseItem[]> onSuccess, Action<string> onError)
        {
            StartCoroutine(SendJsonRequest(
                $"{baseUrl}/cases",
                "GET",
                null,
                false,
                json =>
                {
                    var res = JsonUtility.FromJson<CaseListResponse>(json);
                    if (res != null && res.success)
                    {
                        var list = res.data ?? Array.Empty<CaseItem>();
                        foreach (var item in list)
                        {
                            if (!string.IsNullOrEmpty(item.marker_name))
                            {
                                _caseCacheByMarker[item.marker_name] = item;
                            }
                        }
                        SaveCachedCases();
                        onSuccess?.Invoke(list);
                    }
                    else
                    {
                        onError?.Invoke(res != null ? res.message : "Gagal memuat halaman buku.");
                    }
                },
                (err, _) => onError?.Invoke(err)
            ));
        }

        /// <summary>
        /// Mencatat scan halaman buku ke server (1x per marker per sesi aplikasi).
        /// Jika sedang offline, scan disimpan di HP dan otomatis dikirim ulang saat online.
        /// </summary>
        public void RecordScan(string markerName, Action<ScanData> onSuccess = null, Action<string> onError = null)
        {
            if (string.IsNullOrWhiteSpace(markerName))
            {
                onError?.Invoke("Nama marker kosong.");
                return;
            }

            if (_scannedThisSession.Contains(markerName))
            {
                return;
            }

            _scannedThisSession.Add(markerName);

            var payload = new ScanRequest
            {
                marker_name = markerName,
                scanned_at = DateTime.UtcNow.ToString("o")
            };

            if (!IsLoggedIn || Application.internetReachability == NetworkReachability.NotReachable)
            {
                EnqueueOfflineScan(payload);
                onError?.Invoke("Sedang offline. Scan disimpan di HP dan akan dikirim saat koneksi kembali.");
                return;
            }

            StartCoroutine(SendScanCoroutine(payload, onSuccess, onError));
        }

        /// <summary>
        /// Mengirim ulang antrean scan yang tertunda saat offline.
        /// </summary>
        public void FlushOfflineScans()
        {
            if (_isFlushingOffline || !IsLoggedIn)
            {
                return;
            }

            if (Application.internetReachability == NetworkReachability.NotReachable)
            {
                return;
            }

            var queue = LoadOfflineQueue();
            if (queue.items.Count == 0)
            {
                return;
            }

            StartCoroutine(FlushOfflineScansCoroutine());
        }

        public void ClearSession()
        {
            AuthToken = string.Empty;
            CurrentUser = null;
            _scannedThisSession.Clear();
            PlayerPrefs.DeleteKey(TokenPrefsKey);
            PlayerPrefs.DeleteKey(UserPrefsKey);
            PlayerPrefs.Save();
        }

        private IEnumerator SendScanCoroutine(
            ScanRequest payload,
            Action<ScanData> onSuccess,
            Action<string> onError)
        {
            yield return SendJsonRequest(
                $"{baseUrl}/scan",
                "POST",
                JsonUtility.ToJson(payload),
                true,
                json =>
                {
                    var res = JsonUtility.FromJson<ScanResponse>(json);
                    if (res != null && res.success)
                    {
                        onSuccess?.Invoke(res.data);
                        FlushOfflineScans();
                    }
                    else
                    {
                        onError?.Invoke(res != null ? res.message : "Gagal mencatat scan.");
                    }
                },
                (err, isNetworkError) =>
                {
                    if (isNetworkError)
                    {
                        EnqueueOfflineScan(payload);
                    }
                    onError?.Invoke(err);
                }
            );
        }

        private IEnumerator FlushOfflineScansCoroutine()
        {
            _isFlushingOffline = true;
            var queue = LoadOfflineQueue();
            var remaining = new List<ScanRequest>();
            bool stopFlush = false;

            for (int i = 0; i < queue.items.Count; i++)
            {
                if (stopFlush)
                {
                    remaining.Add(queue.items[i]);
                    continue;
                }

                var item = queue.items[i];
                bool sent = false;
                bool networkFailed = false;

                yield return SendJsonRequest(
                    $"{baseUrl}/scan",
                    "POST",
                    JsonUtility.ToJson(item),
                    true,
                    _ => sent = true,
                    (_, isNetErr) => networkFailed = isNetErr
                );

                if (!sent)
                {
                    if (networkFailed)
                    {
                        remaining.Add(item);
                        stopFlush = true;
                    }
                }
            }

            SaveOfflineQueue(new OfflineScanQueue { items = remaining });
            _isFlushingOffline = false;
        }

        private void EnqueueOfflineScan(ScanRequest item)
        {
            var queue = LoadOfflineQueue();
            queue.items.Add(item);
            SaveOfflineQueue(queue);
        }

        private OfflineScanQueue LoadOfflineQueue()
        {
            string raw = PlayerPrefs.GetString(OfflineScansPrefsKey, string.Empty);
            if (string.IsNullOrEmpty(raw))
            {
                return new OfflineScanQueue();
            }

            var queue = JsonUtility.FromJson<OfflineScanQueue>(raw);
            return queue ?? new OfflineScanQueue();
        }

        private void SaveOfflineQueue(OfflineScanQueue queue)
        {
            PlayerPrefs.SetString(OfflineScansPrefsKey, JsonUtility.ToJson(queue));
            PlayerPrefs.Save();
        }

        private void LoadCachedCases()
        {
            string raw = PlayerPrefs.GetString(CachedCasesPrefsKey, string.Empty);
            if (string.IsNullOrEmpty(raw))
            {
                return;
            }

            var wrapper = JsonUtility.FromJson<CaseListResponse>(raw);
            if (wrapper != null && wrapper.data != null)
            {
                foreach (var item in wrapper.data)
                {
                    if (!string.IsNullOrEmpty(item.marker_name))
                    {
                        _caseCacheByMarker[item.marker_name] = item;
                    }
                }
            }
        }

        private void SaveCachedCases()
        {
            var list = new List<CaseItem>(_caseCacheByMarker.Values);
            var wrapper = new CaseListResponse
            {
                success = true,
                data = list.ToArray(),
                total_data = list.Count
            };
            PlayerPrefs.SetString(CachedCasesPrefsKey, JsonUtility.ToJson(wrapper));
            PlayerPrefs.Save();
        }

        private void SaveSession(AuthData data)
        {
            AuthToken = data.token;
            CurrentUser = data.user;
            PlayerPrefs.SetString(TokenPrefsKey, AuthToken);
            PlayerPrefs.SetString(UserPrefsKey, JsonUtility.ToJson(data.user));
            PlayerPrefs.Save();
        }

        private IEnumerator SendJsonRequest(
            string url,
            string method,
            string jsonBody,
            bool requireAuth,
            Action<string> onSuccess,
            Action<string, bool> onError)
        {
            using (var request = new UnityWebRequest(url, method))
            {
                if (!string.IsNullOrEmpty(jsonBody))
                {
                    byte[] bodyRaw = Encoding.UTF8.GetBytes(jsonBody);
                    request.uploadHandler = new UploadHandlerRaw(bodyRaw);
                }

                request.downloadHandler = new DownloadHandlerBuffer();
                request.SetRequestHeader("Content-Type", "application/json");
                request.SetRequestHeader("Accept", "application/json");

                if (requireAuth)
                {
                    if (!IsLoggedIn)
                    {
                        onError?.Invoke("Pemain belum login.", false);
                        yield break;
                    }
                    request.SetRequestHeader("Authorization", $"Bearer {AuthToken}");
                }

                yield return request.SendWebRequest();

                string responseText = request.downloadHandler != null ? request.downloadHandler.text : string.Empty;

                if (request.result == UnityWebRequest.Result.Success)
                {
                    onSuccess?.Invoke(responseText);
                }
                else
                {
                    bool isNetworkError = request.result == UnityWebRequest.Result.ConnectionError;
                    string serverMessage = TryExtractErrorMessage(responseText);
                    onError?.Invoke(!string.IsNullOrEmpty(serverMessage) ? serverMessage : request.error, isNetworkError);
                }
            }
        }

        private static string TryExtractErrorMessage(string json)
        {
            if (string.IsNullOrEmpty(json))
            {
                return null;
            }

            try
            {
                var err = JsonUtility.FromJson<BaseApiResponse>(json);
                return err != null ? err.message : null;
            }
            catch
            {
                return null;
            }
        }
    }
}
