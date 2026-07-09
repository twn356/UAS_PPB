# Flutter Integration Checklist ✅

## Backend Setup - COMPLETED

### ✅ API Structure
- [x] API Routes sudah dikonfigurasi di `routes/api.php`
- [x] AuthController untuk login/logout
- [x] MemberController dengan CRUD operations
- [x] Sanctum Token-based authentication

### ✅ Test Data
- [x] Test User dibuat:
  - Email: `test@example.com`
  - Password: `password123`
- [x] Sample Member data tersedia

### ✅ Documentation
- [x] API_DOCUMENTATION.md - Lengkap semua endpoint
- [x] FLUTTER_SETUP_GUIDE.md - Setup project + code examples
- [x] FLUTTER_README.md - Quick reference

### ✅ Server Configuration
- [x] Base URL: `http://10.102.130.119:8000/api`
- [x] CORS support active
- [x] JSON responses enabled

---

## API Endpoints Summary

### Authentication
```
POST /api/login          - Login & get token
POST /api/logout         - Logout & revoke token
```

### Members (Protected - require token)
```
GET    /api/members           - Get all members
POST   /api/members           - Create new member
GET    /api/members/{id}      - Get member detail
PUT    /api/members/{id}      - Update member
DELETE /api/members/{id}      - Delete member
```

---

## Flutter Developer Checklist

### Phase 1: Setup
- [ ] Create Flutter project
- [ ] Add dependencies: `http`, `provider`, `shared_preferences`
- [ ] Copy `api_service.dart` dari guide
- [ ] Update Base URL dengan IP server

### Phase 2: Models
- [ ] Create `Member` model
- [ ] Create `User` model (optional)

### Phase 3: Screens
- [ ] Create Login Screen
- [ ] Create Home/List Screen
- [ ] Create Add/Edit Screen
- [ ] Create Detail Screen

### Phase 4: State Management
- [ ] Setup Provider for Member data
- [ ] Setup Provider for Auth state

### Phase 5: Testing
- [ ] Test login endpoint
- [ ] Test get all members
- [ ] Test create member
- [ ] Test update member
- [ ] Test delete member

---

## Testing API with Postman/Insomnia

### 1. Login - Dapatkan Token
```
POST http://10.102.130.119:8000/api/login

Headers:
Content-Type: application/json

Body:
{
  "email": "test@example.com",
  "password": "password123"
}

Response: Copy "token" value untuk digunakan di request berikutnya
```

### 2. Get Members
```
GET http://10.102.130.119:8000/api/members

Headers:
Authorization: Bearer <TOKEN_DARI_LOGIN>
Content-Type: application/json
```

### 3. Create Member
```
POST http://10.102.130.119:8000/api/members

Headers:
Authorization: Bearer <TOKEN>
Content-Type: application/json

Body:
{
  "id_member": "M002",
  "nama": "John Doe",
  "alamat": "Jln Ahmad Yani 50",
  "kota": "Jakarta",
  "kodepos": "12000",
  "email": "john@example.com",
  "hp": "08987654321"
}
```

---

## Common Issues & Solutions

### ❌ Connection Refused
**Problem**: Flutter tidak bisa terhubung ke server
**Solution**:
- Pastikan Laravel server running
- Cek IP address dengan `ipconfig`
- Pastikan Flutter dan server di WiFi yang sama
- Cek Base URL di `api_service.dart`

### ❌ Token Error (401)
**Problem**: "Unauthorized" atau "Token invalid"
**Solution**:
- Login terlebih dahulu
- Pastikan header `Authorization: Bearer <TOKEN>` benar
- Token mungkin expired, login ulang

### ❌ CORS Error
**Problem**: Browser/mobile blocking request
**Solution**:
- Gunakan HTTP (bukan HTTPS) untuk development
- Pastikan server support CORS
- Check browser console untuk detail error

### ❌ Timeout
**Problem**: Request timeout
**Solution**:
- Cek koneksi network
- Increase timeout value di Flutter
- Pastikan server tidak down

---

## File Locations

```
Backend Project Root:
├── API_DOCUMENTATION.md      ← Baca ini untuk endpoint details
├── FLUTTER_SETUP_GUIDE.md    ← Baca ini untuk setup Flutter
├── FLUTTER_README.md         ← Baca ini untuk quick reference
├── routes/
│   └── api.php              ← API routes config
├── app/Http/Controllers/Api/
│   ├── AuthController.php   ← Login/Logout logic
│   └── MemberController.php ← Member CRUD logic
└── database/seeders/
    └── TestUserSeeder.php   ← Test data
```

---

## Next Steps

1. **Baca dokumentasi** - Start dengan `API_DOCUMENTATION.md`
2. **Setup Flutter project** - Ikuti `FLUTTER_SETUP_GUIDE.md`
3. **Test dengan Postman** - Validate setiap endpoint
4. **Integrate ke Flutter** - Copy code dari guide
5. **Deploy** - Update Base URL saat production

---

## Support

Jika ada pertanyaan:
1. Check dokumentasi files
2. Test endpoint dengan Postman/Insomnia
3. Review error messages di console
4. Cek network tab di browser DevTools

---

**Status**: ✅ Ready for Flutter Development
**Last Updated**: 2026-07-09
**Backend**: Laravel 13.19.0
**Database**: MySQL
