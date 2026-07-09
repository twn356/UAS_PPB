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