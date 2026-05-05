// lib/views/auth/forgot_password.dart
import 'dart:io';
import 'package:account_picker/account_picker.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/forgotPasswordViewModel.dart';

class ForgotPasswordScreen extends StatelessWidget {
  const ForgotPasswordScreen({Key? key}) : super(key: key);

  // ✅ جلب الإيميل من حسابات الجهاز (زي شاشة التسجيل)
  Future<void> _pickEmailFromDevice(ForgotPasswordViewModel vm) async {
    try {
      if (!kIsWeb && Platform.isAndroid) {
        final EmailResult? emailResult = await AccountPicker.emailHint();

        if (emailResult == null) return; // المستخدم لغى

        final email = emailResult.email;
        if (email != null && email.isNotEmpty) {
          vm.emailController.text = email;
          // Get.snackbar(
          //   'تم',
          //   'تم اختيار البريد الإلكتروني',
          //   snackPosition: SnackPosition.BOTTOM,
          //   backgroundColor: Colors.green.withOpacity(0.2),
          //   colorText: Colors.black,
          //   duration: const Duration(seconds: 2),
          // );
        }
      }
    } catch (e) {
      debugPrint('❌ Error picking email: $e');
    }
  }

  @override
  Widget build(BuildContext context) {
    final vm = Get.find<ForgotPasswordViewModel>();

    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle(
        statusBarColor: Get.theme.primaryColor,
        statusBarIconBrightness: Brightness.light,
      ),
      child: SafeArea(
        child: Scaffold(
          backgroundColor: Colors.grey[50],
          body: Column(
            children: [
              // ✨ Header
              Container(
                width: double.infinity,
                padding: const EdgeInsets.symmetric(vertical: 32),
                decoration: BoxDecoration(
                  color: Get.theme.primaryColor,
                  borderRadius: const BorderRadius.only(
                    bottomLeft: Radius.circular(32),
                    bottomRight: Radius.circular(32),
                  ),
                ),
                child: Column(
                  children: [
                    Container(
                      padding: const EdgeInsets.all(4),
                      decoration: BoxDecoration(
                        shape: BoxShape.circle,
                        color: Colors.white,
                        boxShadow: [
                          BoxShadow(
                            color: Colors.black.withOpacity(0.1),
                            blurRadius: 10,
                            spreadRadius: 2,
                          ),
                        ],
                      ),
                      child: CircleAvatar(
                        radius: 40,
                        backgroundColor: Colors.grey[100],
                        child: Icon(
                          Icons.lock_reset,
                          size: 44,
                          color: Get.theme.primaryColor,
                        ),
                      ),
                    ),
                    const SizedBox(height: 16),
                    const Text(
                      'نسيت كلمة المرور؟',
                      style: TextStyle(
                        fontSize: 24,
                        fontWeight: FontWeight.bold,
                        color: Colors.white,
                      ),
                    ),
                    const SizedBox(height: 6),
                    Text(
                      'سنرسل لك كود التحقق على بريدك الإلكتروني',
                      textAlign: TextAlign.center,
                      style: TextStyle(
                        fontSize: 13,
                        color: Colors.white.withOpacity(0.9),
                      ),
                    ),
                  ],
                ),
              ),

              // 📋 Form
              Expanded(
                child: SingleChildScrollView(
                  padding: const EdgeInsets.all(20),
                  child: Column(
                    children: [
                      const SizedBox(height: 32),

                      // ✅ حقل الإيميل مع Account Picker
                      _buildEmailField(vm),

                      const SizedBox(height: 12),

                      // ✅ ملاحظة
                      Container(
                        padding: const EdgeInsets.all(12),
                        decoration: BoxDecoration(
                          color: Colors.blue.shade50,
                          borderRadius: BorderRadius.circular(10),
                          border:
                              Border.all(color: Colors.blue.shade200, width: 1),
                        ),
                        child: Row(
                          children: [
                            Icon(Icons.info_outline,
                                color: Colors.blue.shade700, size: 18),
                            const SizedBox(width: 8),
                            Expanded(
                              child: Text(
                                'سيتم إرسال كود التحقق على بريدك الإلكتروني المسجل',
                                style: TextStyle(
                                    fontSize: 12, color: Colors.blue.shade700),
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
              ),

              _buildBottomActions(vm),
            ],
          ),
        ),
      ),
    );
  }

  // ✅ حقل الإيميل مع زرار Account Picker
  Widget _buildEmailField(ForgotPasswordViewModel vm) {
    return TextField(
      controller: vm.emailController,
      keyboardType: TextInputType.emailAddress,
      textInputAction: TextInputAction.done,
      autocorrect: false,
      enableSuggestions: false,
      style: const TextStyle(fontSize: 17, color: Colors.black),
      decoration: InputDecoration(
        prefixIcon: Icon(Icons.email_outlined, color: Colors.grey[600]),
        hintText: 'example@email.com',
        hintStyle: TextStyle(color: Colors.grey[400]),
        // ✅ زرار Account Picker
        suffixIcon: IconButton(
          icon: Icon(
            Icons.account_circle_outlined,
            color: Get.theme.primaryColor,
          ),
          tooltip: 'اختر من حسابات الجهاز',
          onPressed: () => _pickEmailFromDevice(vm),
        ),
        filled: true,
        fillColor: Colors.white,
        contentPadding:
            const EdgeInsets.symmetric(vertical: 16, horizontal: 12),
        enabledBorder: OutlineInputBorder(
          borderSide: BorderSide(color: Colors.grey[300]!, width: 1.5),
          borderRadius: BorderRadius.circular(12),
        ),
        focusedBorder: OutlineInputBorder(
          borderSide: BorderSide(color: Get.theme.primaryColor, width: 2),
          borderRadius: BorderRadius.circular(12),
        ),
      ),
    );
  }

  Widget _buildBottomActions(ForgotPasswordViewModel vm) {
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: Colors.white,
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.05),
            blurRadius: 10,
            offset: const Offset(0, -2),
          ),
        ],
      ),
      child: Obx(() => Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              SizedBox(
                width: double.infinity,
                height: 52,
                child: ElevatedButton(
                  onPressed:
                      vm.isLoading.value ? null : () => vm.sendCodeByEmail(),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: vm.isLoading.value
                        ? Colors.grey[300]
                        : Get.theme.primaryColor,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                    elevation: vm.isLoading.value ? 0 : 2,
                  ),
                  child: vm.isLoading.value
                      ? const SizedBox(
                          height: 24,
                          width: 24,
                          child: CircularProgressIndicator(
                            strokeWidth: 2.5,
                            color: Colors.white,
                          ),
                        )
                      : const Text(
                          'إرسال الكود',
                          style: TextStyle(
                            color: Colors.white,
                            fontWeight: FontWeight.bold,
                            fontSize: 16,
                          ),
                        ),
                ),
              ),
              const SizedBox(height: 12),
              GestureDetector(
                onTap: () => Get.back(),
                child: Text(
                  'رجوع لتسجيل الدخول',
                  style: TextStyle(
                    color: Get.theme.primaryColor,
                    fontSize: 14,
                    fontWeight: FontWeight.w600,
                    decoration: TextDecoration.underline,
                  ),
                ),
              ),
            ],
          )),
    );
  }
}

// ForgotPassword By Mail And Whatsapp

// // lib/views/auth/forgot_password.dart
// import 'package:flutter/material.dart';
// import 'package:flutter/services.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/domain/forgotPasswordViewModel.dart';

// class ForgotPasswordScreen extends StatelessWidget {
//   const ForgotPasswordScreen({Key? key}) : super(key: key);

//   @override
//   Widget build(BuildContext context) {
//     final vm = Get.find<ForgotPasswordViewModel>();

//     return AnnotatedRegion<SystemUiOverlayStyle>(
//       value: SystemUiOverlayStyle(
//         statusBarColor: Get.theme.primaryColor,
//         statusBarIconBrightness: Brightness.light,
//       ),
//       child: SafeArea(
//         child: Scaffold(
//           backgroundColor: Colors.grey[50],
//           body: Column(
//             children: [
//               // ✨ Header
//               Container(
//                 width: double.infinity,
//                 padding: const EdgeInsets.symmetric(vertical: 32),
//                 decoration: BoxDecoration(
//                   color: Get.theme.primaryColor,
//                   borderRadius: const BorderRadius.only(
//                     bottomLeft: Radius.circular(32),
//                     bottomRight: Radius.circular(32),
//                   ),
//                 ),
//                 child: Column(
//                   children: [
//                     Container(
//                       padding: const EdgeInsets.all(4),
//                       decoration: BoxDecoration(
//                         shape: BoxShape.circle,
//                         color: Colors.white,
//                         boxShadow: [
//                           BoxShadow(
//                             color: Colors.black.withOpacity(0.1),
//                             blurRadius: 10,
//                             spreadRadius: 2,
//                           ),
//                         ],
//                       ),
//                       child: CircleAvatar(
//                         radius: 40,
//                         backgroundColor: Colors.grey[100],
//                         child: Icon(
//                           Icons.lock_reset,
//                           size: 44,
//                           color: Get.theme.primaryColor,
//                         ),
//                       ),
//                     ),
//                     const SizedBox(height: 16),
//                     const Text(
//                       'نسيت كلمة المرور؟',
//                       style: TextStyle(
//                         fontSize: 24,
//                         fontWeight: FontWeight.bold,
//                         color: Colors.white,
//                       ),
//                     ),
//                     const SizedBox(height: 6),
//                     Text(
//                       'سنرسل لك كود التحقق',
//                       style: TextStyle(
//                         fontSize: 13,
//                         color: Colors.white.withOpacity(0.9),
//                       ),
//                     ),
//                   ],
//                 ),
//               ),

//               // 📋 Form
//               Expanded(
//                 child: SingleChildScrollView(
//                   padding: const EdgeInsets.all(20),
//                   child: Column(
//                     children: [
//                       const SizedBox(height: 24),

//                       // ✅ اختيار الطريقة
//                       Obx(() => Row(
//                             children: [
//                               Expanded(
//                                 child: _MethodButton(
//                                   label: 'رقم الهاتف',
//                                   icon: Icons.phone_outlined,
//                                   isSelected:
//                                       vm.selectedMethod.value == 'phone',
//                                   onTap: () =>
//                                       vm.selectedMethod.value = 'phone',
//                                 ),
//                               ),
//                               const SizedBox(width: 12),
//                               Expanded(
//                                 child: _MethodButton(
//                                   label: 'البريد الإلكتروني',
//                                   icon: Icons.email_outlined,
//                                   isSelected:
//                                       vm.selectedMethod.value == 'email',
//                                   onTap: () =>
//                                       vm.selectedMethod.value = 'email',
//                                 ),
//                               ),
//                             ],
//                           )),

//                       const SizedBox(height: 24),

//                       // ✅ حقل الهاتف أو الإيميل
//                       Obx(() => vm.selectedMethod.value == 'phone'
//                           ? _buildPhoneField(vm)
//                           : _buildEmailField(vm)),

//                       const SizedBox(height: 12),

//                       // ✅ ملاحظة
//                       Obx(() => Container(
//                             padding: const EdgeInsets.all(12),
//                             decoration: BoxDecoration(
//                               color: Colors.blue.shade50,
//                               borderRadius: BorderRadius.circular(10),
//                               border: Border.all(
//                                   color: Colors.blue.shade200, width: 1),
//                             ),
//                             child: Row(
//                               children: [
//                                 Icon(Icons.info_outline,
//                                     color: Colors.blue.shade700, size: 18),
//                                 const SizedBox(width: 8),
//                                 Expanded(
//                                   child: Text(
//                                     vm.selectedMethod.value == 'phone'
//                                         ? 'سيتم إرسال الكود على واتساب أو بريدك الإلكتروني المسجل'
//                                         : 'سيتم إرسال الكود على بريدك الإلكتروني',
//                                     style: TextStyle(
//                                         fontSize: 12,
//                                         color: Colors.blue.shade700),
//                                   ),
//                                 ),
//                               ],
//                             ),
//                           )),
//                     ],
//                   ),
//                 ),
//               ),

//               // ✅ زرار الإرسال
//               _buildBottomActions(vm),
//             ],
//           ),
//         ),
//       ),
//     );
//   }

//   Widget _buildPhoneField(ForgotPasswordViewModel vm) {
//     return TextField(
//       controller: vm.phoneController,
//       keyboardType: TextInputType.phone,
//       textDirection: TextDirection.ltr,
//       maxLength: 11,
//       inputFormatters: [
//         FilteringTextInputFormatter.digitsOnly,
//         LengthLimitingTextInputFormatter(11),
//       ],
//       style: const TextStyle(fontSize: 17, color: Colors.black),
//       decoration: InputDecoration(
//         prefixIcon: Icon(Icons.phone_outlined, color: Colors.grey[600]),
//         hintText: '01012345678',
//         hintStyle: TextStyle(color: Colors.grey[400]),
//         filled: true,
//         fillColor: Colors.white,
//         counterText: '',
//         contentPadding:
//             const EdgeInsets.symmetric(vertical: 16, horizontal: 12),
//         enabledBorder: OutlineInputBorder(
//           borderSide: BorderSide(color: Colors.grey[300]!, width: 1.5),
//           borderRadius: BorderRadius.circular(12),
//         ),
//         focusedBorder: OutlineInputBorder(
//           borderSide: BorderSide(color: Get.theme.primaryColor, width: 2),
//           borderRadius: BorderRadius.circular(12),
//         ),
//       ),
//     );
//   }

//   Widget _buildEmailField(ForgotPasswordViewModel vm) {
//     return TextField(
//       controller: vm.emailController,
//       // ✅ الكيبورد بيفتح إيميل على طول
//       keyboardType: TextInputType.emailAddress,
//       textInputAction: TextInputAction.done,
//       // ✅ مش محتاج textDirection هنا - بيسبب مشكلة في بعض الأجهزة
//       autocorrect: false,
//       enableSuggestions: false,
//       style: const TextStyle(fontSize: 17, color: Colors.black),
//       decoration: InputDecoration(
//         prefixIcon: Icon(Icons.email_outlined, color: Colors.grey[600]),
//         hintText: 'example@email.com',
//         hintStyle: TextStyle(color: Colors.grey[400]),
//         filled: true,
//         fillColor: Colors.white,
//         contentPadding:
//             const EdgeInsets.symmetric(vertical: 16, horizontal: 12),
//         enabledBorder: OutlineInputBorder(
//           borderSide: BorderSide(color: Colors.grey[300]!, width: 1.5),
//           borderRadius: BorderRadius.circular(12),
//         ),
//         focusedBorder: OutlineInputBorder(
//           borderSide: BorderSide(color: Get.theme.primaryColor, width: 2),
//           borderRadius: BorderRadius.circular(12),
//         ),
//       ),
//     );
//   }

//   Widget _buildBottomActions(ForgotPasswordViewModel vm) {
//     return Container(
//       padding: const EdgeInsets.all(20),
//       decoration: BoxDecoration(
//         color: Colors.white,
//         boxShadow: [
//           BoxShadow(
//             color: Colors.black.withOpacity(0.05),
//             blurRadius: 10,
//             offset: const Offset(0, -2),
//           ),
//         ],
//       ),
//       child: Obx(() => Column(
//             mainAxisSize: MainAxisSize.min,
//             children: [
//               SizedBox(
//                 width: double.infinity,
//                 height: 52,
//                 child: ElevatedButton(
//                   onPressed: vm.isLoading.value
//                       ? null
//                       : () {
//                           if (vm.selectedMethod.value == 'phone') {
//                             vm.sendCodeByPhone();
//                           } else {
//                             vm.sendCodeByEmail();
//                           }
//                         },
//                   style: ElevatedButton.styleFrom(
//                     backgroundColor: vm.isLoading.value
//                         ? Colors.grey[300]
//                         : Get.theme.primaryColor,
//                     shape: RoundedRectangleBorder(
//                       borderRadius: BorderRadius.circular(12),
//                     ),
//                     elevation: vm.isLoading.value ? 0 : 2,
//                   ),
//                   child: vm.isLoading.value
//                       ? const SizedBox(
//                           height: 24,
//                           width: 24,
//                           child: CircularProgressIndicator(
//                             strokeWidth: 2.5,
//                             color: Colors.white,
//                           ),
//                         )
//                       : const Text(
//                           'إرسال الكود',
//                           style: TextStyle(
//                             color: Colors.white,
//                             fontWeight: FontWeight.bold,
//                             fontSize: 16,
//                           ),
//                         ),
//                 ),
//               ),
//               const SizedBox(height: 12),
//               GestureDetector(
//                 onTap: () => Get.back(),
//                 child: Text(
//                   'رجوع لتسجيل الدخول',
//                   style: TextStyle(
//                     color: Get.theme.primaryColor,
//                     fontSize: 14,
//                     fontWeight: FontWeight.w600,
//                     decoration: TextDecoration.underline,
//                   ),
//                 ),
//               ),
//             ],
//           )),
//     );
//   }
// }

// // ✅ زرار اختيار الطريقة
// class _MethodButton extends StatelessWidget {
//   final String label;
//   final IconData icon;
//   final bool isSelected;
//   final VoidCallback onTap;

//   const _MethodButton({
//     required this.label,
//     required this.icon,
//     required this.isSelected,
//     required this.onTap,
//   });

//   @override
//   Widget build(BuildContext context) {
//     return GestureDetector(
//       onTap: onTap,
//       child: AnimatedContainer(
//         duration: const Duration(milliseconds: 200),
//         padding: const EdgeInsets.symmetric(vertical: 14),
//         decoration: BoxDecoration(
//           color: isSelected ? Get.theme.primaryColor : Colors.white,
//           borderRadius: BorderRadius.circular(12),
//           border: Border.all(
//             color: isSelected ? Get.theme.primaryColor : Colors.grey[300]!,
//             width: isSelected ? 2 : 1.5,
//           ),
//           boxShadow: isSelected
//               ? [
//                   BoxShadow(
//                     color: Get.theme.primaryColor.withOpacity(0.2),
//                     blurRadius: 8,
//                     offset: const Offset(0, 2),
//                   )
//                 ]
//               : [],
//         ),
//         child: Column(
//           children: [
//             Icon(icon,
//                 color: isSelected ? Colors.white : Colors.grey[600], size: 24),
//             const SizedBox(height: 6),
//             Text(
//               label,
//               style: TextStyle(
//                 fontSize: 12,
//                 fontWeight: FontWeight.w600,
//                 color: isSelected ? Colors.white : Colors.grey[700],
//               ),
//             ),
//           ],
//         ),
//       ),
//     );
//   }
// }
