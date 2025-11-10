import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';

class PasienPage extends StatefulWidget {
  final String baseUrl;

  PasienPage({required this.baseUrl});

  @override
  _PasienPageState createState() => _PasienPageState();
}

class _PasienPageState extends State<PasienPage> {
  List<dynamic> _pasien = [];
  final _namaController = TextEditingController();
  final _usernameController = TextEditingController();
  final _alamatController = TextEditingController();
  final _noHpController = TextEditingController();

  @override
  void initState() {
    super.initState();
    fetchPasien();
  }

  Future<void> fetchPasien() async {
    final response = await http.get(Uri.parse('${widget.baseUrl}/pasien'));
    if (response.statusCode == 200) {
      setState(() {
        _pasien = json.decode(response.body)['data'];
      });
    } else {
      throw Exception('Failed to fetch pasien');
    }
  }

  Future<void> addPasien() async {
    if (_namaController.text.isNotEmpty ||
        _usernameController.text.isNotEmpty ||
        _alamatController.text.isNotEmpty ||
        _noHpController.text.isNotEmpty)
      return;
    await http.post(
      Uri.parse('${widget.baseUrl}/pasien'),
      headers: {'Content-Type': 'application/json'},
      body: json.encode({
        'nama': _namaController.text,
        'username': _usernameController.text,
        'alamat': _alamatController.text,
        'no_hp': _noHpController.text
      })
    );
    _namaController.clear();
    _usernameController.clear();
    _alamatController.clear();
    _noHpController.clear();
    fetchPasien();
  }

  Future<void> deletePasien(int id) async {
    await http.delete(Uri.parse('${widget.baseUrl}/pasien/$id'));
    fetchPasien();
  }

  void showAddDialog() {
    showDialog(
      context: context,
      builder: (_) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
        title: Text("Tambah Pasien", style: TextStyle(color: Colors.blue)),
        content: SingleChildScrollView(
          child: Column(
            children: [
              buildTextField(_namaController, "Nama Pasien"),
              SizedBox(height: 10),
              buildTextField(_usernameController, "Username"),
              SizedBox(height: 10),
              buildTextField(_alamatController, "Alamat"),
              SizedBox(height: 10),
              buildTextField(_noHpController, "No. HP",
                  keyboardType: TextInputType.phone),
            ],
          ),
        ),
        actions: [
          TextButton(
            onPressed: () {
              Navigator.pop(context);
              _namaController.clear();
              _usernameController.clear();
              _alamatController.clear();
              _noHpController.clear();
            },
            child: Text("Batal", style: TextStyle(color: Colors.grey)),
          ),
          ElevatedButton(
            style: ElevatedButton.styleFrom(
              backgroundColor: Colors.blue,
              shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12)),
            ),
            onPressed: () {
              addPasien();
              Navigator.pop(context);
            },
            child: Text("Simpan", style: TextStyle(color: Colors.white)),
          ),
        ],
      ),
    );
  }

  Widget buildTextField(TextEditingController controller, String hint,
      {TextInputType keyboardType = TextInputType.text}) {
    return TextField(
      controller: controller,
      keyboardType: keyboardType,
      decoration: InputDecoration(
        hintText: hint,
        filled: true,
        fillColor: Colors.blue[50],
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: BorderSide(color: Colors.blue),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: BorderSide(color: Colors.blue, width: 2),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.blue[50],
      appBar: AppBar(
        backgroundColor: Colors.blue,
        title: Text("Data Pasien", style: TextStyle(color: Colors.white)),
        centerTitle: true,
        elevation: 0,
      ),
      floatingActionButton: FloatingActionButton(
        backgroundColor: Colors.blue,
        onPressed: showAddDialog,
        child: Icon(Icons.add, color: Colors.white),
      ),
      body: _pasien.isEmpty
          ? Center(
              child: Text(
                "Belum ada pasien",
                style: TextStyle(fontSize: 16, color: Colors.blueGrey),
              ),
            )
          : ListView.builder(
              padding: EdgeInsets.all(12),
              itemCount: _pasien.length,
              itemBuilder: (context, index) {
                final item = _pasien[index];
                return Card(
                  shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(16)),
                  color: Colors.white,
                  elevation: 3,
                  margin: EdgeInsets.symmetric(vertical: 6),
                  child: ListTile(
                    contentPadding:
                        EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                    leading: CircleAvatar(
                      backgroundColor: Colors.blue,
                      child: Text(
                        item['nama'][0].toUpperCase(),
                        style: TextStyle(color: Colors.white),
                      ),
                    ),
                    title: Text(
                      item['nama'],
                      style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w600,
                        color: Colors.black,
                      ),
                    ),
                    subtitle: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text("Username: ${item['username']}"),
                        Text("Alamat: ${item['alamat']}"),
                        Text("No HP: ${item['no_hp']}"),
                      ],
                    ),
                    trailing: IconButton(
                      icon: Icon(Icons.delete, color: Colors.red),
                      onPressed: () => deletePasien(item['id']),
                    ),
                  ),
                );
              },
            ),
    );
  }
}
