import 'package:http/http.dart' as http;
import 'dart:convert';

class ApiService {
  static const String baseUrl = 'http://127.0.0.1:8000/api';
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