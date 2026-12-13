using UnityEngine;
using UnityEngine.UI;
using PlugIt.Api;

namespace PlugIt.Examples
{
    /// <summary>
    /// Contoh script UI untuk menghubungkan tombol Login, Tab Materi, dan Simpan Progres Kasus di Unity.
    /// Pasang di GameObject bersama PlugitApiClient, lalu hubungkan field di Inspector.
    /// </summary>
    public class PlugitExampleController : MonoBehaviour
    {
        [SerializeField] private PlugitApiClient apiClient;

        [Header("Contoh Input Login")]
        [SerializeField] private InputField usernameInput;
        [SerializeField] private InputField passwordInput;
        [SerializeField] private Text statusText;

        [Header("Contoh Tampilan Materi")]
        [SerializeField] private Text materiTitleText;
        [SerializeField] private Text materiContentText;
        [SerializeField] private RawImage materiImage;

        public void OnClickLogin()
        {
            apiClient.Login(
                usernameInput.text,
                passwordInput.text,
                authData =>
                {
                    statusText.text = $"Login sukses! Halo {authData.user.name}";
                },
                error =>
                {
                    statusText.text = $"Login gagal: {error}";
                }
            );
        }

        public void OnClickLoadBelajar() => LoadFirstMaterialByCategory("belajar");
        public void OnClickLoadKartu() => LoadFirstMaterialByCategory("kartu");
        public void OnClickLoadTutorial() => LoadFirstMaterialByCategory("tutorial");

        private void LoadFirstMaterialByCategory(string category)
        {
            apiClient.GetMaterials(
                category,
                items =>
                {
                    if (items.Length == 0)
                    {
                        statusText.text = $"Belum ada materi pada tab {category}.";
                        return;
                    }

                    var first = items[0];
                    materiTitleText.text = first.title;
                    materiContentText.text = first.content;

                    if (!string.IsNullOrEmpty(first.image_url) && materiImage != null)
                    {
                        apiClient.DownloadMaterialImage(
                            first.image_url,
                            texture => materiImage.texture = texture,
                            err => Debug.LogWarning($"Gagal memuat gambar: {err}")
                        );
                    }
                },
                error =>
                {
                    statusText.text = $"Gagal mengambil materi: {error}";
                }
            );
        }

        /// <summary>
        /// Panggil method ini saat pemain menyelesaikan kasus AR di Unity.
        /// Contoh: OnCaseCompleted("KASUS-01", "Ending Aman", "Selesai dalam 45 detik");
        /// </summary>
        public void OnCaseCompleted(string caseCode, string endingAchieved, string notes = "")
        {
            apiClient.SaveProgress(
                caseCode,
                endingAchieved,
                notes,
                progress =>
                {
                    statusText.text = $"Progres tersimpan: {progress.ending_achieved}";
                },
                error =>
                {
                    statusText.text = $"Gagal menyimpan progres: {error}";
                }
            );
        }
    }
}
