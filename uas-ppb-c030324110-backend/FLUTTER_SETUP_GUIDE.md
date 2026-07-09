# Flutter App Setup Guide

## 1. Setup Project Flutter

### Create New Flutter Project
```bash
flutter create member_app
cd member_app
```

### Add Dependencies
Edit `pubspec.yaml`:
```yaml
dependencies:
  flutter:
    sdk: flutter
  http: ^1.1.0
  provider: ^6.0.0
  shared_preferences: ^2.0.0
```

### Install Dependencies
```bash
flutter pub get
```

---

## 2. Create API Service

Create file: `lib/services/api_service.dart`

```dart
import 'package:http/http.dart' as http;
import 'dart:convert';

class ApiService {
  static const String baseUrl = 'http://10.102.130.119:8000/api';
  static String? token;

  // LOGIN
  static Future<Map<String, dynamic>> login(
      String email, String password) async {
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/login'),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode({
          'email': email,
          'password': password,
        }),
      );

      final data = jsonDecode(response.body);
      if (response.statusCode == 200 && data['success'] == true) {
        token = data['token'];
        return data;
      }
      return {'success': false, 'message': data['message'] ?? 'Login failed'};
    } catch (e) {
      return {'success': false, 'message': 'Network error: $e'};
    }
  }

  // GET ALL MEMBERS
  static Future<List<Map<String, dynamic>>> getMembers() async {
    if (token == null) {
      return [];
    }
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
        return List<Map<String, dynamic>>.from(data['data']);
      }
      return [];
    } catch (e) {
      return [];
    }
  }

  // CREATE MEMBER
  static Future<Map<String, dynamic>> addMember(
      Map<String, dynamic> memberData) async {
    if (token == null) {
      return {'success': false, 'message': 'Token not found'};
    }
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/members'),
        headers: {
          'Authorization': 'Bearer $token',
          'Content-Type': 'application/json',
        },
        body: jsonEncode(memberData),
      );

      final data = jsonDecode(response.body);
      if (response.statusCode == 201) {
        return data;
      }
      return {'success': false, 'message': data['message'] ?? 'Failed'};
    } catch (e) {
      return {'success': false, 'message': 'Error: $e'};
    }
  }

  // GET MEMBER DETAIL
  static Future<Map<String, dynamic>> getMember(int id) async {
    if (token == null) {
      return {'success': false, 'message': 'Token not found'};
    }
    try {
      final response = await http.get(
        Uri.parse('$baseUrl/members/$id'),
        headers: {
          'Authorization': 'Bearer $token',
          'Content-Type': 'application/json',
        },
      );

      final data = jsonDecode(response.body);
      if (response.statusCode == 200) {
        return data;
      }
      return {'success': false, 'message': 'Not found'};
    } catch (e) {
      return {'success': false, 'message': 'Error: $e'};
    }
  }

  // UPDATE MEMBER
  static Future<Map<String, dynamic>> updateMember(
      int id, Map<String, dynamic> memberData) async {
    if (token == null) {
      return {'success': false, 'message': 'Token not found'};
    }
    try {
      final response = await http.put(
        Uri.parse('$baseUrl/members/$id'),
        headers: {
          'Authorization': 'Bearer $token',
          'Content-Type': 'application/json',
        },
        body: jsonEncode(memberData),
      );

      final data = jsonDecode(response.body);
      if (response.statusCode == 200) {
        return data;
      }
      return {'success': false, 'message': data['message'] ?? 'Failed'};
    } catch (e) {
      return {'success': false, 'message': 'Error: $e'};
    }
  }

  // DELETE MEMBER
  static Future<Map<String, dynamic>> deleteMember(int id) async {
    if (token == null) {
      return {'success': false, 'message': 'Token not found'};
    }
    try {
      final response = await http.delete(
        Uri.parse('$baseUrl/members/$id'),
        headers: {
          'Authorization': 'Bearer $token',
          'Content-Type': 'application/json',
        },
      );

      final data = jsonDecode(response.body);
      if (response.statusCode == 200) {
        return data;
      }
      return {'success': false, 'message': data['message'] ?? 'Failed'};
    } catch (e) {
      return {'success': false, 'message': 'Error: $e'};
    }
  }

  // LOGOUT
  static Future<bool> logout() async {
    if (token == null) {
      return false;
    }
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/logout'),
        headers: {
          'Authorization': 'Bearer $token',
          'Content-Type': 'application/json',
        },
      );

      if (response.statusCode == 200) {
        token = null;
        return true;
      }
      return false;
    } catch (e) {
      return false;
    }
  }
}
```

---

## 3. Create Models

Create file: `lib/models/member.dart`

```dart
class Member {
  int id;
  String idMember;
  String nama;
  String? alamat;
  String? kota;
  String? kodepos;
  String email;
  String? hp;

  Member({
    required this.id,
    required this.idMember,
    required this.nama,
    this.alamat,
    this.kota,
    this.kodepos,
    required this.email,
    this.hp,
  });

  factory Member.fromJson(Map<String, dynamic> json) {
    return Member(
      id: json['id'],
      idMember: json['id_member'],
      nama: json['nama'],
      alamat: json['alamat'],
      kota: json['kota'],
      kodepos: json['kodepos'],
      email: json['email'],
      hp: json['hp'],
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id_member': idMember,
      'nama': nama,
      'alamat': alamat,
      'kota': kota,
      'kodepos': kodepos,
      'email': email,
      'hp': hp,
    };
  }
}
```

---

## 4. Create Provider

Create file: `lib/providers/member_provider.dart`

```dart
import 'package:flutter/material.dart';
import 'package:member_app/models/member.dart';
import 'package:member_app/services/api_service.dart';

class MemberProvider extends ChangeNotifier {
  List<Member> members = [];
  bool isLoading = false;
  String? errorMessage;

  // Load all members
  Future<void> loadMembers() async {
    isLoading = true;
    notifyListeners();

    try {
      final result = await ApiService.getMembers();
      members = result.map((json) => Member.fromJson(json)).toList();
      errorMessage = null;
    } catch (e) {
      errorMessage = e.toString();
    }

    isLoading = false;
    notifyListeners();
  }

  // Add new member
  Future<bool> addMember(Member member) async {
    try {
      final response = await ApiService.addMember(member.toJson());
      if (response['success'] == true) {
        await loadMembers();
        return true;
      }
      errorMessage = response['message'];
      return false;
    } catch (e) {
      errorMessage = e.toString();
      return false;
    }
  }

  // Update member
  Future<bool> updateMember(int id, Member member) async {
    try {
      final response = await ApiService.updateMember(id, member.toJson());
      if (response['success'] == true) {
        await loadMembers();
        return true;
      }
      errorMessage = response['message'];
      return false;
    } catch (e) {
      errorMessage = e.toString();
      return false;
    }
  }

  // Delete member
  Future<bool> deleteMember(int id) async {
    try {
      final response = await ApiService.deleteMember(id);
      if (response['success'] == true) {
        await loadMembers();
        return true;
      }
      errorMessage = response['message'];
      return false;
    } catch (e) {
      errorMessage = e.toString();
      return false;
    }
  }
}
```

---

## 5. Create Login Page

Create file: `lib/screens/login_screen.dart`

```dart
import 'package:flutter/material.dart';
import 'package:member_app/services/api_service.dart';
import 'home_screen.dart';

class LoginScreen extends StatefulWidget {
  @override
  _LoginScreenState createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final emailController = TextEditingController();
  final passwordController = TextEditingController();
  bool isLoading = false;

  void login() async {
    if (emailController.text.isEmpty || passwordController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Email dan password harus diisi')),
      );
      return;
    }

    setState(() => isLoading = true);

    final result = await ApiService.login(
      emailController.text,
      passwordController.text,
    );

    setState(() => isLoading = false);

    if (result['success'] == true) {
      Navigator.pushReplacement(
        context,
        MaterialPageRoute(builder: (context) => HomeScreen()),
      );
    } else {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(result['message'] ?? 'Login failed')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Member Management - Login')),
      body: Padding(
        padding: EdgeInsets.all(20),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            TextField(
              controller: emailController,
              decoration: InputDecoration(
                labelText: 'Email',
                border: OutlineInputBorder(),
              ),
            ),
            SizedBox(height: 20),
            TextField(
              controller: passwordController,
              obscureText: true,
              decoration: InputDecoration(
                labelText: 'Password',
                border: OutlineInputBorder(),
              ),
            ),
            SizedBox(height: 30),
            isLoading
                ? CircularProgressIndicator()
                : ElevatedButton(
                    onPressed: login,
                    child: Text('Login'),
                    style: ElevatedButton.styleFrom(
                      minimumSize: Size(double.infinity, 50),
                    ),
                  ),
          ],
        ),
      ),
    );
  }

  @override
  void dispose() {
    emailController.dispose();
    passwordController.dispose();
    super.dispose();
  }
}
```

---

## 6. Create Main App (Entry Point)

Create file: `lib/main.dart`

```dart
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:member_app/providers/member_provider.dart';
import 'package:member_app/screens/login_screen.dart';
import 'package:member_app/screens/home_screen.dart';
import 'package:member_app/services/api_service.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        ChangeNotifierProvider(create: (_) => MemberProvider()),
      ],
      child: MaterialApp(
        title: 'Member Management',
        theme: ThemeData(
          primarySwatch: Colors.blue,
          useMaterial3: true,
          appBarTheme: AppBarTheme(
            backgroundColor: Color(0xFF667eea),
            foregroundColor: Colors.white,
            elevation: 0,
          ),
          elevatedButtonTheme: ElevatedButtonThemeData(
            style: ElevatedButton.styleFrom(
              backgroundColor: Color(0xFF667eea),
              foregroundColor: Colors.white,
              padding: EdgeInsets.symmetric(horizontal: 20, vertical: 12),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(8),
              ),
            ),
          ),
        ),
        home: ApiService.token != null ? HomeScreen() : LoginScreen(),
      ),
    );
  }
}
```

---

## 7. Create Home Screen (Main Screen)

Create file: `lib/screens/home_screen.dart`

```dart
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:member_app/providers/member_provider.dart';
import 'package:member_app/models/member.dart';
import 'package:member_app/services/api_service.dart';
import 'package:member_app/screens/login_screen.dart';

class HomeScreen extends StatefulWidget {
  @override
  _HomeScreenState createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  @override
  void initState() {
    super.initState();
    Provider.of<MemberProvider>(context, listen: false).loadMembers();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Row(
          children: [
            Icon(Icons.people, size: 24),
            SizedBox(width: 10),
            Text('Member Management'),
          ],
        ),
        actions: [
          IconButton(
            icon: Icon(Icons.logout),
            onPressed: () => _logout(context),
            tooltip: 'Logout',
          ),
        ],
      ),
      body: Consumer<MemberProvider>(
        builder: (context, memberProvider, _) {
          if (memberProvider.isLoading) {
            return Center(child: CircularProgressIndicator());
          }

          if (memberProvider.members.isEmpty) {
            return Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(Icons.inbox, size: 80, color: Colors.grey),
                  SizedBox(height: 20),
                  Text(
                    'Belum ada data member',
                    style: TextStyle(fontSize: 18, color: Colors.grey),
                  ),
                  SizedBox(height: 10),
                  Text(
                    'Klik tombol + untuk menambah member baru',
                    style: TextStyle(fontSize: 14, color: Colors.grey),
                  ),
                ],
              ),
            );
          }

          return ListView.builder(
            padding: EdgeInsets.all(10),
            itemCount: memberProvider.members.length,
            itemBuilder: (context, index) {
              final member = memberProvider.members[index];
              return MemberCard(
                member: member,
                onEdit: () => _editMember(context, member),
                onDelete: () => _deleteMember(context, member),
              );
            },
          );
        },
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () => _addMember(context),
        backgroundColor: Color(0xFF667eea),
        child: Icon(Icons.add),
        tooltip: 'Add Member',
      ),
    );
  }

  void _addMember(BuildContext context) {
    Navigator.push(
      context,
      MaterialPageRoute(builder: (_) => AddEditMemberScreen()),
    );
  }

  void _editMember(BuildContext context, Member member) {
    Navigator.push(
      context,
      MaterialPageRoute(
        builder: (_) => AddEditMemberScreen(member: member),
      ),
    );
  }

  void _deleteMember(BuildContext context, Member member) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: Text('Hapus Member'),
        content: Text('Yakin ingin menghapus ${member.nama}?'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: Text('Batal'),
          ),
          TextButton(
            onPressed: () async {
              Navigator.pop(context);
              final success = await Provider.of<MemberProvider>(
                context,
                listen: false,
              ).deleteMember(member.id);

              if (success) {
                ScaffoldMessenger.of(context).showSnackBar(
                  SnackBar(content: Text('Member berhasil dihapus')),
                );
              } else {
                ScaffoldMessenger.of(context).showSnackBar(
                  SnackBar(
                    content: Text('Gagal menghapus member'),
                    backgroundColor: Colors.red,
                  ),
                );
              }
            },
            child: Text('Hapus', style: TextStyle(color: Colors.red)),
          ),
        ],
      ),
    );
  }

  void _logout(BuildContext context) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: Text('Logout'),
        content: Text('Yakin ingin logout?'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: Text('Batal'),
          ),
          TextButton(
            onPressed: () async {
              await ApiService.logout();
              Navigator.of(context).pushAndRemoveUntil(
                MaterialPageRoute(builder: (_) => LoginScreen()),
                (route) => false,
              );
            },
            child: Text('Logout', style: TextStyle(color: Colors.red)),
          ),
        ],
      ),
    );
  }
}

// Widget untuk menampilkan member card
class MemberCard extends StatelessWidget {
  final Member member;
  final VoidCallback onEdit;
  final VoidCallback onDelete;

  const MemberCard({
    required this.member,
    required this.onEdit,
    required this.onDelete,
  });

  @override
  Widget build(BuildContext context) {
    return Card(
      margin: EdgeInsets.symmetric(vertical: 8),
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        member.nama,
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                          color: Color(0xFF2d3748),
                        ),
                      ),
                      SizedBox(height: 4),
                      Container(
                        padding: EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                        decoration: BoxDecoration(
                          color: Color(0xFF667eea).withOpacity(0.1),
                          borderRadius: BorderRadius.circular(4),
                        ),
                        child: Text(
                          member.idMember,
                          style: TextStyle(
                            fontSize: 12,
                            color: Color(0xFF667eea),
                            fontWeight: FontWeight.w600,
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            SizedBox(height: 12),
            Divider(height: 1),
            SizedBox(height: 12),
            Row(
              children: [
                Icon(Icons.email, size: 16, color: Colors.grey),
                SizedBox(width: 8),
                Expanded(
                  child: Text(
                    member.email,
                    style: TextStyle(fontSize: 13, color: Color(0xFF4a5568)),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
              ],
            ),
            SizedBox(height: 8),
            if (member.hp != null && member.hp!.isNotEmpty)
              Row(
                children: [
                  Icon(Icons.phone, size: 16, color: Colors.grey),
                  SizedBox(width: 8),
                  Text(
                    member.hp ?? '-',
                    style: TextStyle(fontSize: 13, color: Color(0xFF4a5568)),
                  ),
                ],
              ),
            if (member.alamat != null && member.alamat!.isNotEmpty) ...[
              SizedBox(height: 8),
              Row(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Icon(Icons.location_on, size: 16, color: Colors.grey),
                  SizedBox(width: 8),
                  Expanded(
                    child: Text(
                      '${member.alamat}, ${member.kota} ${member.kodepos}',
                      style: TextStyle(fontSize: 13, color: Color(0xFF4a5568)),
                    ),
                  ),
                ],
              ),
            ],
            SizedBox(height: 16),
            Row(
              mainAxisAlignment: MainAxisAlignment.end,
              children: [
                ElevatedButton.icon(
                  onPressed: onEdit,
                  icon: Icon(Icons.edit, size: 18),
                  label: Text('Edit'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Color(0xFF4facfe),
                  ),
                ),
                SizedBox(width: 8),
                ElevatedButton.icon(
                  onPressed: onDelete,
                  icon: Icon(Icons.delete, size: 18),
                  label: Text('Hapus'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Color(0xFFf5576c),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }
}

// Screen untuk Add/Edit Member
class AddEditMemberScreen extends StatefulWidget {
  final Member? member;

  const AddEditMemberScreen({this.member});

  @override
  _AddEditMemberScreenState createState() => _AddEditMemberScreenState();
}

class _AddEditMemberScreenState extends State<AddEditMemberScreen> {
  late TextEditingController idMemberController;
  late TextEditingController namaController;
  late TextEditingController alamatController;
  late TextEditingController kotaController;
  late TextEditingController kodeposController;
  late TextEditingController emailController;
  late TextEditingController hpController;

  bool isLoading = false;
  bool isEditing = false;

  @override
  void initState() {
    super.initState();
    isEditing = widget.member != null;

    idMemberController = TextEditingController(text: widget.member?.idMember ?? '');
    namaController = TextEditingController(text: widget.member?.nama ?? '');
    alamatController = TextEditingController(text: widget.member?.alamat ?? '');
    kotaController = TextEditingController(text: widget.member?.kota ?? '');
    kodeposController = TextEditingController(text: widget.member?.kodepos ?? '');
    emailController = TextEditingController(text: widget.member?.email ?? '');
    hpController = TextEditingController(text: widget.member?.hp ?? '');
  }

  @override
  void dispose() {
    idMemberController.dispose();
    namaController.dispose();
    alamatController.dispose();
    kotaController.dispose();
    kodeposController.dispose();
    emailController.dispose();
    hpController.dispose();
    super.dispose();
  }

  void _saveMember() async {
    if (namaController.text.isEmpty ||
        emailController.text.isEmpty ||
        idMemberController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Nama, Email, dan ID Member harus diisi')),
      );
      return;
    }

    setState(() => isLoading = true);

    final member = Member(
      id: widget.member?.id ?? 0,
      idMember: idMemberController.text,
      nama: namaController.text,
      alamat: alamatController.text.isEmpty ? null : alamatController.text,
      kota: kotaController.text.isEmpty ? null : kotaController.text,
      kodepos: kodeposController.text.isEmpty ? null : kodeposController.text,
      email: emailController.text,
      hp: hpController.text.isEmpty ? null : hpController.text,
    );

    bool success;
    final memberProvider = Provider.of<MemberProvider>(context, listen: false);

    if (isEditing) {
      success = await memberProvider.updateMember(widget.member!.id, member);
    } else {
      success = await memberProvider.addMember(member);
    }

    setState(() => isLoading = false);

    if (success) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(isEditing ? 'Member berhasil diperbarui' : 'Member berhasil ditambahkan'),
        ),
      );
      Navigator.pop(context);
    } else {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Gagal menyimpan member'),
          backgroundColor: Colors.red,
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(isEditing ? 'Edit Member' : 'Tambah Member'),
      ),
      body: SingleChildScrollView(
        padding: EdgeInsets.all(20),
        child: Column(
          children: [
            _buildTextField('ID Member', idMemberController, isEnabled: !isEditing),
            SizedBox(height: 16),
            _buildTextField('Nama *', namaController),
            SizedBox(height: 16),
            _buildTextField('Email *', emailController, keyboardType: TextInputType.emailAddress),
            SizedBox(height: 16),
            _buildTextField('No. HP', hpController, keyboardType: TextInputType.phone),
            SizedBox(height: 16),
            _buildTextField('Alamat', alamatController, maxLines: 3),
            SizedBox(height: 16),
            _buildTextField('Kota', kotaController),
            SizedBox(height: 16),
            _buildTextField('Kodepos', kodeposController),
            SizedBox(height: 30),
            Row(
              children: [
                Expanded(
                  child: ElevatedButton(
                    onPressed: () => Navigator.pop(context),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: Colors.grey,
                    ),
                    child: Text('Batal'),
                  ),
                ),
                SizedBox(width: 10),
                Expanded(
                  child: isLoading
                      ? Center(child: CircularProgressIndicator())
                      : ElevatedButton(
                          onPressed: _saveMember,
                          child: Text(isEditing ? 'Update' : 'Simpan'),
                        ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildTextField(
    String label,
    TextEditingController controller, {
    TextInputType keyboardType = TextInputType.text,
    int maxLines = 1,
    bool isEnabled = true,
  }) {
    return TextField(
      controller: controller,
      enabled: isEnabled,
      keyboardType: keyboardType,
      maxLines: maxLines,
      decoration: InputDecoration(
        labelText: label,
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(8),
        ),
        filled: !isEnabled,
        fillColor: isEnabled ? null : Colors.grey[100],
      ),
    );
  }
}
```

---

## IMPORTANT NOTES

1. **Ganti Base URL** - Sesuaikan dengan IP address server kamu:
   ```
   http://10.102.130.119:8000/api
   ```

2. **Test Credentials** - Gunakan akun test yang ada di database Laravel

3. **Android Manifest** - Tambahkan permission di `android/app/src/main/AndroidManifest.xml`:
   ```xml
   <uses-permission android:name="android.permission.INTERNET" />
   ```

4. **iOS Setup** - Edit `ios/Runner/Info.plist` untuk allow HTTP:
   ```xml
   <key>NSAppTransportSecurity</key>
   <dict>
       <key>NSAllowsArbitraryLoads</key>
       <true/>
   </dict>
   ```

5. **Testing** - Run dengan:
   ```bash
   flutter run
   ```

---

## Troubleshooting

- **Connection refused** → Pastikan server Laravel sedang running
- **Token expired** → Login ulang untuk mendapatkan token baru
- **CORS error** → Pastikan menggunakan HTTP (bukan HTTPS untuk development)
- **API timeout** → Cek koneksi network dan IP address

