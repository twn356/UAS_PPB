# API Documentation - Member Management

## Base URL
```
http://10.102.130.119:8000/api
```

## Autentikasi
Semua endpoint API (kecuali login) memerlukan Bearer Token. Dapatkan token dari endpoint `/api/login`

### Header yang Diperlukan:
```
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json
```

---

## 1. LOGIN

### Endpoint
```
POST /api/login
```

### Request Body
```json
{
  "email": "user@example.com",
  "password": "password"
}
```

### Response (Success - 200)
```json
{
  "success": true,
  "message": "Login Berhasil",
  "token": "1|AbCdEfGhIjKlMnOpQrStUvWxYz...",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "user@example.com",
    "created_at": "2026-07-09T10:00:00.000000Z",
    "updated_at": "2026-07-09T10:00:00.000000Z"
  }
}
```

### Response (Error - 401)
```json
{
  "success": false,
  "message": "Kredensial yang diberikan salah."
}
```

---

## 2. GET ALL MEMBERS

### Endpoint
```
GET /api/members
```

### Headers
```
Authorization: Bearer YOUR_TOKEN
```

### Response (Success - 200)
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "id_member": "M001",
      "nama": "FAHRA RAGITA",
      "alamat": "Jln Dipatiukur 112-114",
      "kota": "Bandung",
      "kodepos": "40132",
      "email": "fahra@example.com",
      "hp": "08123456789",
      "created_at": "2026-07-09T10:00:00.000000Z",
      "updated_at": "2026-07-09T10:00:00.000000Z"
    }
  ]
}
```

---

## 3. CREATE MEMBER (ADD NEW)

### Endpoint
```
POST /api/members
```

### Headers
```
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json
```

### Request Body
```json
{
  "id_member": "M002",
  "nama": "BUDI SANTOSO",
  "alamat": "Jln Ahmad Yani 50",
  "kota": "Jakarta",
  "kodepos": "12000",
  "email": "budi@example.com",
  "hp": "08987654321"
}
```

### Response (Success - 201)
```json
{
  "success": true,
  "message": "Data Member Berhasil Disimpan",
  "data": {
    "id": 2,
    "id_member": "M002",
    "nama": "BUDI SANTOSO",
    "alamat": "Jln Ahmad Yani 50",
    "kota": "Jakarta",
    "kodepos": "12000",
    "email": "budi@example.com",
    "hp": "08987654321",
    "created_at": "2026-07-09T11:30:00.000000Z",
    "updated_at": "2026-07-09T11:30:00.000000Z"
  }
}
```

---

## 4. GET MEMBER DETAIL

### Endpoint
```
GET /api/members/{id}
```

### Headers
```
Authorization: Bearer YOUR_TOKEN
```

### Example
```
GET /api/members/1
```

### Response (Success - 200)
```json
{
  "success": true,
  "data": {
    "id": 1,
    "id_member": "M001",
    "nama": "FAHRA RAGITA",
    "alamat": "Jln Dipatiukur 112-114",
    "kota": "Bandung",
    "kodepos": "40132",
    "email": "fahra@example.com",
    "hp": "08123456789",
    "created_at": "2026-07-09T10:00:00.000000Z",
    "updated_at": "2026-07-09T10:00:00.000000Z"
  }
}
```

### Response (Error - 404)
```json
{
  "success": false,
  "message": "Data tidak ditemukan"
}
```

---

## 5. UPDATE MEMBER

### Endpoint
```
PUT /api/members/{id}
```

### Headers
```
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json
```

### Example
```
PUT /api/members/1
```

### Request Body (minimal)
```json
{
  "nama": "FAHRA RAGITA UPDATED",
  "email": "fahra-new@example.com"
}
```

### Response (Success - 200)
```json
{
  "success": true,
  "message": "Data Member Berhasil Diperbarui",
  "data": {
    "id": 1,
    "id_member": "M001",
    "nama": "FAHRA RAGITA UPDATED",
    "alamat": "Jln Dipatiukur 112-114",
    "kota": "Bandung",
    "kodepos": "40132",
    "email": "fahra-new@example.com",
    "hp": "08123456789",
    "created_at": "2026-07-09T10:00:00.000000Z",
    "updated_at": "2026-07-09T12:00:00.000000Z"
  }
}
```

---

## 6. DELETE MEMBER

### Endpoint
```
DELETE /api/members/{id}
```

### Headers
```
Authorization: Bearer YOUR_TOKEN
```

### Example
```
DELETE /api/members/1
```

### Response (Success - 200)
```json
{
  "success": true,
  "message": "Data Member Berhasil Dihapus"
}
```

---

## 7. LOGOUT

### Endpoint
```
POST /api/logout
```

### Headers
```
Authorization: Bearer YOUR_TOKEN
```

### Response (Success - 200)
```json
{
  "success": true,
  "message": "Berhasil Logout"
}
```

---

## FLUTTER IMPLEMENTATION EXAMPLE

### 1. Service Class untuk API
```dart
import 'package:http/http.dart' as http;
import 'dart:convert';

class ApiService {
  static const String baseUrl = 'http://10.102.130.119:8000/api';
  static String? token;

  // Login
  static Future<Map<String, dynamic>> login(String email, String password) async {
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/login'),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode({
          'email': email,
          'password': password,
        }),
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        token = data['token'];
        return data;
      } else {
        return {'success': false, 'message': 'Login failed'};
      }
    } catch (e) {
      return {'success': false, 'message': e.toString()};
    }
  }

  // Get All Members
  static Future<List<dynamic>> getMembers() async {
    try {
      final response = await http.get(
        Uri.parse('$baseUrl/members'),
        headers: {
          'Authorization': 'Bearer $token',
          'Content-Type': 'application/json',
        },
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        return data['data'];
      } else {
        return [];
      }
    } catch (e) {
      return [];
    }
  }

  // Create Member
  static Future<bool> addMember(Map<String, dynamic> memberData) async {
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/members'),
        headers: {
          'Authorization': 'Bearer $token',
          'Content-Type': 'application/json',
        },
        body: jsonEncode(memberData),
      );

      return response.statusCode == 201;
    } catch (e) {
      return false;
    }
  }

  // Update Member
  static Future<bool> updateMember(int id, Map<String, dynamic> memberData) async {
    try {
      final response = await http.put(
        Uri.parse('$baseUrl/members/$id'),
        headers: {
          'Authorization': 'Bearer $token',
          'Content-Type': 'application/json',
        },
        body: jsonEncode(memberData),
      );

      return response.statusCode == 200;
    } catch (e) {
      return false;
    }
  }

  // Delete Member
  static Future<bool> deleteMember(int id) async {
    try {
      final response = await http.delete(
        Uri.parse('$baseUrl/members/$id'),
        headers: {
          'Authorization': 'Bearer $token',
          'Content-Type': 'application/json',
        },
      );

      return response.statusCode == 200;
    } catch (e) {
      return false;
    }
  }
}
```

### 2. Pubspec Dependencies
```yaml
dependencies:
  flutter:
    sdk: flutter
  http: ^1.1.0
  provider: ^6.0.0  # untuk state management
```

---

## TEST CREDENTIALS

Email: `test@example.com`
Password: `password`

(Sesuaikan dengan user yang ada di database)

---

## NOTES

- Semua request (kecuali login) HARUS menyertakan Bearer Token
- Token diperoleh dari response login
- Semua response menggunakan format JSON
- Error akan mengembalikan status code yang sesuai (401, 404, 422, dst)
- Base URL dapat diubah sesuai dengan deployment server

