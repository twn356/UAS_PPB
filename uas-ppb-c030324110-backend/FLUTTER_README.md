# Member Management - Backend for Flutter

## 🎯 Quick Start untuk Flutter Developer

### Server Info
- **Base URL**: `http://10.102.130.119:8000/api`
- **Status**: ✅ Ready for Flutter Integration

### 📋 Test Credentials
```
Email: test@example.com
Password: password123
```

### 📚 Documentation Files

1. **API_DOCUMENTATION.md** - Lengkap semua endpoint API dengan contoh request/response
2. **FLUTTER_SETUP_GUIDE.md** - Step-by-step setup Flutter project + code examples

### 🚀 Features yang Tersedia

✅ **Authentication**
- Login dengan token Sanctum
- Logout
- Token-based API access

✅ **Member Management (CRUD)**
- Get all members
- Get single member detail
- Create new member
- Update member data
- Delete member

### 📱 Flutter Quick Test

```dart
// 1. Login
final result = await ApiService.login('test@example.com', 'password123');

// 2. Get Members
final members = await ApiService.getMembers();

// 3. Add Member
await ApiService.addMember({
  'id_member': 'M002',
  'nama': 'John Doe',
  'alamat': '...',
  'kota': '...',
  'kodepos': '...',
  'email': '...',
  'hp': '...'
});
```

### ⚙️ Important Configuration

Edit URL di Flutter project `lib/services/api_service.dart`:
```dart
static const String baseUrl = 'http://10.102.130.119:8000/api';
```

### 🔐 Authentication Flow

1. User login dengan email & password
2. Dapatkan token dari response
3. Gunakan token di header `Authorization: Bearer TOKEN` untuk semua request
4. Token akan expire, user perlu login ulang

### 🛠️ Development Tips

- Semua request harus include `Content-Type: application/json`
- Semua response dalam format JSON
- Error handling perlu diimplementasi di Flutter
- Test dengan Postman/Insomnia sebelum integrate ke Flutter

### 📞 Need Help?

Baca file dokumentasi:
- `API_DOCUMENTATION.md` - Untuk detail setiap endpoint
- `FLUTTER_SETUP_GUIDE.md` - Untuk setup project Flutter

---

**Created**: 2026-07-09
**Backend**: Laravel 13.19.0
**Database**: MySQL
**Ready for Mobile Development** ✅
