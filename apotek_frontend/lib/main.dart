import 'package:flutter/material.dart';
import 'package:apotek_frontend/page/pasien_page.dart';

void main() {
  runApp(MyApp());
}

class MyApp extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Apotek',
      theme: ThemeData(primarySwatch: Colors.blue),
      home: HomePage(),
    );
  }
}

class HomePage extends StatelessWidget {
  final String baseUrl = 'http://192.168.1.211:8000/api';

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Apotek'),
      ),
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            ElevatedButton(
              onPressed: () => Navigator.push(context, MaterialPageRoute
              (builder: (_) => PasienPage(baseUrl: baseUrl))),
              child: Text('Dashboard Apotek'),
            ),
          ],
        ),
      ),
    );
  }
}
