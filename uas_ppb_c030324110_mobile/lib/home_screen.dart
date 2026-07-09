import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'member_provider.dart';
import 'member.dart';
import 'api_service.dart';
import 'login_screen.dart';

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