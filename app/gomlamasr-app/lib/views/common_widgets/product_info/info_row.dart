import 'package:flutter/material.dart';
import 'package:get/get.dart';

class InfoRow extends StatelessWidget {
  final String text; // النص الذي سيتم عرضه
  final IconData icon; // الأيقونة التي سيتم عرضها
  final VoidCallback onArrowPressed; // دالة عند الضغط على الأيقونة

  // Constructor
  const InfoRow({
    Key? key,
    required this.text,
    required this.icon,
    required this.onArrowPressed,
  }) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        color: Get.theme.colorScheme.background, // خلفية الـ InfoRow
        borderRadius: BorderRadius.circular(12), // درجة الحواف الدائرية
        boxShadow: [
          BoxShadow(
            color: Colors.black12,
            blurRadius: 4,
            offset: Offset(0, 2), // ظل خفيف أسفل الـ Container
          ),
        ],
      ),
      child: Padding(
        padding: const EdgeInsets.all(8.0),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            // الأيقونة الأصلية (أيقونة inventory)
            Icon(
              icon, // استخدام الأيقونة الممررة
              color: Colors.blueGrey, // تغيير اللون
              size: 20, // حجم الأيقونة
            ),
            const SizedBox(width: 18),
            // النص
            Text(
              text, // النص الممرر
              style: TextStyle(
                fontSize: 16,
                color: Get.theme.primaryColor, // تغيير لون النص
                fontWeight: FontWeight.bold, // تحديد سمك الخط
              ),
            ),
            const SizedBox(width: 70),
            // أيقونة السهم (الرجوع)
            IconButton(
              icon: Icon(
                Icons.arrow_forward_sharp, // أيقونة السهم
                color: Colors.black, // لون الأيقونة
                size: 20, // حجم الأيقونة
              ),
              onPressed: onArrowPressed, // تنفيذ الدالة عند الضغط
            ),
          ],
        ),
      ),
    );
  }
}
