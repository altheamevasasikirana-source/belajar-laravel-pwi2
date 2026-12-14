using System;
using System.Collections;
using System.Text;
using UnityEngine;
using UnityEngine.Networking;

namespace PlugIt.Api
{
    public class PlugitApiClient : MonoBehaviour
    {
        private const string TokenPrefsKey = "PLUGIT_API_TOKEN";

        [Header("Konfigurasi Server Laravel")]
        [Tooltip("Ganti dengan IP/Domain VPS saat deploy, misal: https://plugit.domainkamu.com/api/plugit")]
        public string baseUrl = "http://127.0.0.1:8000/api/plugit";

        public string AuthToken { get; private set; }
        public UserData CurrentUser { get; private set; }

        public bool IsLoggedIn => !string.IsNullOrEmpty(AuthToken);

        private void Awake()
        {
            AuthToken = PlayerPrefs.GetString(TokenPrefsKey, string.Empty);
        }

        public void Register(
            string playerName,
            string username,
            string email,
            string password,
            Action<AuthData> onSuccess,
            Action<string> onError)
        {
            var payload = new RegisterRequest
            {
                name = playerName,
                username = username,
                email = email,
                password = password
            };

            StartCoroutine(SendJsonRequest(
                $"{baseUrl}/register",
                "POST",
                JsonUtility.ToJson(payload),
                false,
                json =>
                {
                    var res = JsonUtility.FromJson<AuthResponse>(json);
                    if (res != null && res.success && res.data != null)
                    {
                        SaveSession(res.data);
                        onSuccess?.Invoke(res.data);
                    }
                    else
                    {
                        onError?.Invoke(res != null ? res.message : "Registrasi gagal.");
                    }
                },
                onError
            ));
        }

        public void Login(
            string usernameOrEmail,
            string password,
            Action<AuthData> onSuccess,
            Action<string> onError)
        {
            var payload = new LoginRequest
            {
                login = usernameOrEmail,
                password = password
            };

            StartCoroutine(SendJsonRequest(
                $"{baseUrl}/login",
                "POST",
                JsonUtility.ToJson(payload),
                false,
                json =>
                {
                    var res = JsonUtility.FromJson<AuthResponse>(json);
                    if (res != null && res.success && res.data != null)
                    {
                        SaveSession(res.data);
                        onSuccess?.Invoke(res.data);
                    }
                    else
                    {
                        onError?.Invoke(res != null ? res.message : "Login gagal.");
                    }
                },
                onError
            ));
        }

        public void Logout(Action onComplete = null)
        {
            if (!IsLoggedIn)
            {
                ClearSession();
                onComplete?.Invoke();
                return;
            }

            StartCoroutine(SendJsonRequest(
                $"{baseUrl}/logout",
                "POST",
                "{}",
                true,
                _ =>
                {
                    ClearSession();
                    onComplete?.Invoke();
                },
                _ =>
                {
                    ClearSession();
                    onComplete?.Invoke();
                }
            ));
        }

        /// <summary>
        /// Ambil materi berdasarkan tab: "belajar", "kartu", "tutorial", atau "" untuk semua.
        /// </summary>
        public void GetMaterials(
            string category,
            Action<MaterialItem[]> onSuccess,
            Action<string> onError)
        {
            string url = string.IsNullOrEmpty(category)
                ? $"{baseUrl}/materials"
                : $"{baseUrl}/materials?category={UnityWebRequest.EscapeURL(category)}";

            StartCoroutine(SendJsonRequest(
                url,
                "GET",
                null,
                false,
                json =>
                {
                    var res = JsonUtility.FromJson<MaterialListResponse>(json);
                    if (res != null && res.success)
                    {
                        onSuccess?.Invoke(res.data ?? Array.Empty<MaterialItem>());
                    }
                    else
                    {
                        onError?.Invoke(res != null ? res.message : "Gagal memuat materi.");
                    }
                },
                onError
            ));
        }

        public void DownloadMaterialImage(
            string imageUrl,
            Action<Texture2D> onSuccess,
            Action<string> onError)
        {
            if (string.IsNullOrEmpty(imageUrl))
            {
                onError?.Invoke("URL gambar kosong.");
                return;
            }

            StartCoroutine(DownloadTextureCoroutine(imageUrl, onSuccess, onError));
        }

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
                        onSuccess?.Invoke(res.data ?? Array.Empty<CaseItem>());
                    }
                    else
                    {
                        onError?.Invoke(res != null ? res.message : "Gagal memuat daftar kasus.");
                    }
                },
                onError
            ));
        }

        /// <summary>
        /// Ambil detail 1 kasus beserta info_text untuk Button Informasi 3D berdasarkan case_code (misal "KASUS-01") atau marker_name.
        /// </summary>
        public void GetCaseDetail(string caseCodeOrMarker, Action<CaseItem> onSuccess, Action<string> onError)
        {
            string escaped = UnityWebRequest.EscapeURL(caseCodeOrMarker);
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
                        onSuccess?.Invoke(res.data);
                    }
                    else
                    {
                        onError?.Invoke(res != null ? res.message : "Gagal memuat detail kasus.");
                    }
                },
                onError
            ));
        }

        public void GetMyProgress(Action<ProgressItem[]> onSuccess, Action<string> onError)
        {
            StartCoroutine(SendJsonRequest(
                $"{baseUrl}/progress",
                "GET",
                null,
                true,
                json =>
                {
                    var res = JsonUtility.FromJson<ProgressListResponse>(json);
                    if (res != null && res.success)
                    {
                        onSuccess?.Invoke(res.data ?? Array.Empty<ProgressItem>());
                    }
                    else
                    {
                        onError?.Invoke(res != null ? res.message : "Gagal memuat progres.");
                    }
                },
                onError
            ));
        }

        public void SaveProgress(
            string caseCode,
            string endingAchieved,
            string notes,
            Action<ProgressItem> onSuccess,
            Action<string> onError)
        {
            var payload = new SaveProgressRequest
            {
                case_code = caseCode,
                ending_achieved = endingAchieved,
                notes = notes
            };

            StartCoroutine(SendJsonRequest(
                $"{baseUrl}/progress",
                "POST",
                JsonUtility.ToJson(payload),
                true,
                json =>
                {
                    var res = JsonUtility.FromJson<ProgressSaveResponse>(json);
                    if (res != null && res.success && res.data != null)
                    {
                        onSuccess?.Invoke(res.data);
                    }
                    else
                    {
                        onError?.Invoke(res != null ? res.message : "Gagal menyimpan progres.");
                    }
                },
                onError
            ));
        }

        private void SaveSession(AuthData data)
        {
            AuthToken = data.token;
            CurrentUser = data.user;
            PlayerPrefs.SetString(TokenPrefsKey, AuthToken);
            PlayerPrefs.Save();
        }

        public void ClearSession()
        {
            AuthToken = string.Empty;
            CurrentUser = null;
            PlayerPrefs.DeleteKey(TokenPrefsKey);
            PlayerPrefs.Save();
        }

        private IEnumerator SendJsonRequest(
            string url,
            string method,
            string jsonBody,
            bool requireAuth,
            Action<string> onSuccess,
            Action<string> onError)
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
                        onError?.Invoke("Pemain belum login.");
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
                    string serverMessage = TryExtractErrorMessage(responseText);
                    onError?.Invoke(!string.IsNullOrEmpty(serverMessage) ? serverMessage : request.error);
                }
            }
        }

        private IEnumerator DownloadTextureCoroutine(
            string url,
            Action<Texture2D> onSuccess,
            Action<string> onError)
        {
            using (var request = UnityWebRequestTexture.GetTexture(url))
            {
                yield return request.SendWebRequest();

                if (request.result == UnityWebRequest.Result.Success)
                {
                    Texture2D texture = DownloadHandlerTexture.GetContent(request);
                    onSuccess?.Invoke(texture);
                }
                else
                {
                    onError?.Invoke(request.error);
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
