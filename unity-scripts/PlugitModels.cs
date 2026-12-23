using System;
using System.Collections.Generic;

namespace PlugIt.Api
{
    [Serializable]
    public class QuickRegisterRequest
    {
        public string name;
    }

    [Serializable]
    public class RegisterRequest
    {
        public string name;
        public string username;
        public string email;
        public string password;
    }

    [Serializable]
    public class LoginRequest
    {
        public string login;
        public string password;
    }

    [Serializable]
    public class ScanRequest
    {
        public string marker_name;
        public string scanned_at;
    }

    [Serializable]
    public class OfflineScanQueue
    {
        public List<ScanRequest> items = new List<ScanRequest>();
    }

    [Serializable]
    public class SaveProgressRequest
    {
        public string case_code;
        public string ending_achieved;
        public string notes;
    }

    [Serializable]
    public class UserData
    {
        public int id;
        public string name;
        public string username;
        public string email;
        public string role;
    }

    [Serializable]
    public class AuthData
    {
        public string token;
        public UserData user;
    }

    [Serializable]
    public class AuthResponse
    {
        public bool success;
        public string message;
        public AuthData data;
    }

    [Serializable]
    public class MaterialItem
    {
        public int id;
        public string category;
        public string title;
        public string content;
        public string image_path;
        public string image_url;
        public int sort_order;
        public bool is_active;
    }

    [Serializable]
    public class MaterialListResponse
    {
        public bool success;
        public string message;
        public int total_data;
        public MaterialItem[] data;
    }

    [Serializable]
    public class CaseItem
    {
        public int id;
        public string case_code;
        public int page_number;
        public string marker_name;
        public string title;
        public string object_3d_name;
        public string description;
        public string info_text;
        public string[] available_endings;
        public bool is_active;
    }

    [Serializable]
    public class CaseSingleResponse
    {
        public bool success;
        public string message;
        public CaseItem data;
    }

    [Serializable]
    public class CaseListResponse
    {
        public bool success;
        public string message;
        public int total_data;
        public CaseItem[] data;
    }

    [Serializable]
    public class ScanData
    {
        public int page_number;
        public string marker_name;
        public int scan_count;
    }

    [Serializable]
    public class ScanResponse
    {
        public bool success;
        public string message;
        public ScanData data;
    }

    [Serializable]
    public class ProgressCaseSummary
    {
        public int id;
        public string case_code;
        public string title;
        public string description;
    }

    [Serializable]
    public class ProgressItem
    {
        public int id;
        public int user_id;
        public int game_case_id;
        public string ending_achieved;
        public string notes;
        public string played_at;
        public ProgressCaseSummary game_case;
    }

    [Serializable]
    public class ProgressListResponse
    {
        public bool success;
        public string message;
        public int total_data;
        public ProgressItem[] data;
    }

    [Serializable]
    public class ProgressSaveResponse
    {
        public bool success;
        public string message;
        public ProgressItem data;
    }

    [Serializable]
    public class BaseApiResponse
    {
        public bool success;
        public string message;
    }
}
