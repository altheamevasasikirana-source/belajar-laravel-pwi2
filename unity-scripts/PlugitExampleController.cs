using UnityEngine;
using UnityEngine.UI;
using PlugIt.Api;

namespace PlugIt.Examples
{
    /// <summary>
    /// Contoh menghubungkan Login (nama saja), Vuforia Target Found (scan + ambil teks Informasi),
    /// dan tombol Informasi di Unity dengan PlugitApiClient.
    /// </summary>
    public class PlugitExampleController : MonoBehaviour
    {
        [SerializeField] private PlugitApiClient apiClient;

        [Header("Layar Login (cukup isi nama)")]
        [SerializeField] private GameObject loginPanel;
        [SerializeField] private InputField namaInput;
        [SerializeField] private Text statusText;

        [Header("Pop-up Tombol Informasi 3D")]
        [SerializeField] private GameObject infoPanel;
        [SerializeField] private Text infoTitleText;
        [SerializeField] private Text infoDetailText;

        private string _currentMarkerName;

        private void Start()
        {
            // Jika token sudah tersimpan di HP, pemain tidak perlu login ulang
            if (apiClient.IsLoggedIn)
            {
                if (loginPanel != null) loginPanel.SetActive(false);
                if (statusText != null && apiClient.CurrentUser != null)
                {
                    statusText.text = $"Halo {apiClient.CurrentUser.name}";
                }
            }
        }

        public void OnClickMasuk()
        {
            string nama = namaInput != null ? namaInput.text.Trim() : string.Empty;
            if (string.IsNullOrEmpty(nama))
            {
                if (statusText != null) statusText.text = "Nama tidak boleh kosong.";
                return;
            }

            apiClient.QuickRegister(
                nama,
                authData =>
                {
                    if (loginPanel != null) loginPanel.SetActive(false);
                    if (statusText != null)
                    {
                        statusText.text = $"Selamat datang {authData.user.name} ({authData.user.username})";
                    }
                },
                error =>
                {
                    if (statusText != null) statusText.text = $"Gagal masuk: {error}";
                }
            );
        }

        /// <summary>
        /// Panggil dari event OnTargetFound Vuforia dengan parameter ImageTargetBehaviour.TargetName.
        /// </summary>
        public void OnVuforiaTargetFound(string targetName)
        {
            _currentMarkerName = targetName;

            // 1. Catat scan halaman ke server (otomatis 1x per halaman per sesi, atau antre jika offline)
            apiClient.RecordScan(targetName);

            // 2. Ambil teks Informasi terbaru dari server untuk halaman ini
            apiClient.GetCaseByMarker(
                targetName,
                page =>
                {
                    if (infoTitleText != null) infoTitleText.text = page.title;
                    if (infoDetailText != null) infoDetailText.text = page.info_text;
                },
                error =>
                {
                    Debug.LogWarning($"Gagal mengambil teks informasi untuk {targetName}: {error}");
                }
            );
        }

        public void OnClickInfoButton()
        {
            if (infoPanel != null) infoPanel.SetActive(true);

            if (!string.IsNullOrEmpty(_currentMarkerName))
            {
                apiClient.GetCaseByMarker(
                    _currentMarkerName,
                    page =>
                    {
                        if (infoTitleText != null) infoTitleText.text = page.title;
                        if (infoDetailText != null) infoDetailText.text = page.info_text;
                    },
                    null
                );
            }
        }
    }
}
