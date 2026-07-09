import 'package:flutter/material.dart';
import 'member.dart';
import 'api_service.dart';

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