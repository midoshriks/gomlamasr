// lib/utils/app_snackbar.dart

import 'package:flutter/material.dart';
import 'package:get/get.dart';

class AppSnackbar {
  static void _show({
    required String title,
    required String message,
    required Color bgColor,
    required Color textColor,
    required Color iconBgColor,
    required IconData icon,
  }) {
    Get.snackbar(
      '',
      '',
      snackPosition: SnackPosition.TOP,
      duration: const Duration(seconds: 3),
      isDismissible: true,
      dismissDirection: DismissDirection.horizontal,
      margin: EdgeInsets.symmetric(
        horizontal: Get.width * 0.08,
        vertical: 16,
      ),
      padding: EdgeInsets.zero,
      backgroundColor: Colors.transparent,
      boxShadows: [],
      titleText: const SizedBox.shrink(),
      messageText: Container(
        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
        decoration: BoxDecoration(
          color: bgColor,
          borderRadius: BorderRadius.circular(14),
          border: Border.all(
            color: textColor.withOpacity(0.2),
            width: 0.5,
          ),
        ),
        child: Row(
          children: [
            // ── أيقونة دايرة
            Container(
              width: 36,
              height: 36,
              decoration: BoxDecoration(
                color: iconBgColor,
                shape: BoxShape.circle,
              ),
              child: Icon(icon, color: textColor, size: 20),
            ),
            const SizedBox(width: 12),

            // ── النص
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text(
                    title,
                    style: TextStyle(
                      color: textColor.withOpacity(0.85),
                      fontSize: 14,
                      fontWeight: FontWeight.w600,
                    ),
                  ),
                  const SizedBox(height: 2),
                  Text(
                    message,
                    style: TextStyle(
                      color: textColor,
                      fontSize: 13,
                    ),
                  ),
                ],
              ),
            ),

            // ── زرار الإغلاق
            GestureDetector(
              onTap: () => Get.closeCurrentSnackbar(),
              child: Icon(Icons.close,
                  color: textColor.withOpacity(0.5), size: 16),
            ),
          ],
        ),
      ),
    );
  }

  // ── خطأ
  static void error(String message, {String title = 'خطأ'}) {
    _show(
      title: title,
      message: message,
      bgColor: const Color(0xFFFCEBEB).withOpacity(0.92),
      textColor: const Color(0xFFA32D2D),
      iconBgColor: const Color(0xFFE24B4A).withOpacity(0.15),
      icon: Icons.cancel_outlined,
    );
  }

  // ── نجاح
  static void success(String message, {String title = 'تم بنجاح'}) {
    _show(
      title: title,
      message: message,
      bgColor: const Color(0xFFEAF3DE).withOpacity(0.92),
      textColor: const Color(0xFF3B6D11),
      iconBgColor: const Color(0xFF639922).withOpacity(0.15),
      icon: Icons.check_circle_outline,
    );
  }

  // ── تنبيه
  static void warning(String message, {String title = 'تنبيه'}) {
    _show(
      title: title,
      message: message,
      bgColor: const Color(0xFFFAEEDA).withOpacity(0.92),
      textColor: const Color(0xFF854F0B),
      iconBgColor: const Color(0xFFBA7517).withOpacity(0.15),
      icon: Icons.warning_amber_outlined,
    );
  }

  // ── معلومة
  static void info(String message, {String title = 'معلومة'}) {
    _show(
      title: title,
      message: message,
      bgColor: const Color(0xFFE6F1FB).withOpacity(0.92),
      textColor: const Color(0xFF185FA5),
      iconBgColor: const Color(0xFF378ADD).withOpacity(0.15),
      icon: Icons.info_outline,
    );
  }
}


// use 
// ✅ الجديد
// AppSnackbar.error('حدث خطأ');
// AppSnackbar.success('تمت الإضافة للسلة');
// AppSnackbar.warning('لازم تختار الخصائص');
// AppSnackbar.info('هذا الإعلان للعرض فقط');