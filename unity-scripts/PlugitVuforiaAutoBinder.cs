using UnityEngine;
using UnityEngine.UI;
using Vuforia;
using PlugIt.Api;

namespace PlugIt.Examples
{
    /// <summary>
    /// Pasang script ini pada 1 GameObject di scene ScanAR (misalnya ARManager).
    /// Script otomatis membaca seluruh ImageTarget (Hal15 .. Hal58) di scene,
    /// mencatat scan ke server saat marker terdeteksi, dan mengisi teks pop-up tombol Informasi.
    /// </summary>
    public class PlugitVuforiaAutoBinder : MonoBehaviour
    {
        [SerializeField] private PlugitApiClient apiClient;

        [Header("Pop-up Tombol Informasi 3D")]
        [SerializeField] private GameObject infoPanel;
        [SerializeField] private Text infoTitleText;
        [SerializeField] private Text infoDetailText;

        private string _activeMarkerName;
        private ObserverBehaviour[] _observers;

        private void Awake()
        {
            if (apiClient == null)
            {
                apiClient = FindFirstObjectByType<PlugitApiClient>();
            }
        }

        private void Start()
        {
            _observers = FindObjectsByType<ObserverBehaviour>(FindObjectsSortMode.None);
            foreach (var observer in _observers)
            {
                observer.OnTargetStatusChanged += HandleTargetStatusChanged;
            }
        }

        private void OnDestroy()
        {
            if (_observers == null) return;
            foreach (var observer in _observers)
            {
                if (observer != null)
                {
                    observer.OnTargetStatusChanged -= HandleTargetStatusChanged;
                }
            }
        }

        private void HandleTargetStatusChanged(ObserverBehaviour behaviour, TargetStatus targetStatus)
        {
            bool isTracked = targetStatus.Status == Status.TRACKED
                || targetStatus.Status == Status.EXTENDED_TRACKED;

            if (!isTracked || apiClient == null)
            {
                return;
            }

            string markerName = behaviour.TargetName;
            if (string.IsNullOrEmpty(markerName))
            {
                markerName = behaviour.gameObject.name;
            }

            _activeMarkerName = markerName;

            // Catat scan 1x per halaman per sesi (atau masuk antrean offline jika tidak ada internet)
            apiClient.RecordScan(markerName);

            // Ambil teks Informasi untuk halaman ini dari server
            LoadInfoForMarker(markerName);
        }

        public void OnClickInfoButton()
        {
            if (infoPanel != null) infoPanel.SetActive(true);

            if (!string.IsNullOrEmpty(_activeMarkerName) && apiClient != null)
            {
                LoadInfoForMarker(_activeMarkerName);
            }
        }

        private void LoadInfoForMarker(string markerName)
        {
            apiClient.GetCaseByMarker(
                markerName,
                page =>
                {
                    if (infoTitleText != null) infoTitleText.text = page.title;
                    if (infoDetailText != null)
                    {
                        infoDetailText.text = string.IsNullOrEmpty(page.info_text)
                            ? "Teks informasi untuk halaman ini belum diisi di web admin."
                            : page.info_text;
                    }
                },
                error =>
                {
                    Debug.LogWarning($"[PLUG IT] Gagal memuat info untuk {markerName}: {error}");
                }
            );
        }
    }
}
