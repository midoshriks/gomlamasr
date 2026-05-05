import 'package:flutter/material.dart';

// كومبوننت بطاقة وصف المنتج
class ProductDescriptionCard extends StatelessWidget {
  final String title;
  final String description;

  // Constructor لتحديد العنوان والوصف
  const ProductDescriptionCard({
    Key? key,
    required this.title,
    required this.description,
  }) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        Expanded(
          child: Container(
            padding: EdgeInsets.all(10),
            decoration: BoxDecoration(
              color: Colors.white, // خلفية بيضاء ناعمة
              borderRadius: BorderRadius.circular(8), // حواف مدورة
              boxShadow: [
                BoxShadow(
                  color: Colors.grey.withOpacity(0.2), // تأثير الظل
                  spreadRadius: 1,
                  blurRadius: 4,
                  offset: Offset(0, 2),
                ),
              ],
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // العنوان داخل الـ Container
                Text(
                  title,
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                    color: Colors.black, // لون العنوان أسود
                  ),
                ),

                const SizedBox(height: 4),
                Divider(
                  color: Colors.grey,
                  thickness: 1, // سمك الخط
                ),
                const SizedBox(height: 10),
                Text(
                  description,
                  style: TextStyle(
                    fontSize: 16,
                    color: Colors.black87,
                    height: 1.6, // ضبط تباعد الأسطر
                  ),
                ),
              ],
            ),
          ),
        ),
      ],
    );
  }
}
