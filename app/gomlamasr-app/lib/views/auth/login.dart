// lib/views/login.dart
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/loginViewModel.dart';
import 'package:gomlamasr/domain/forgotPasswordViewModel.dart';

class LoginScreen extends GetView<LoginViewModel> {
  const LoginScreen({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context) {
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
              // ✨ Header Section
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
                          Icons.person_outline,
                          size: 44,
                          color: Get.theme.primaryColor,
                        ),
                      ),
                    ),
                    const SizedBox(height: 16),
                    const Text(
                      'تسجيل الدخول',
                      style: TextStyle(
                        fontSize: 24,
                        fontWeight: FontWeight.bold,
                        color: Colors.white,
                      ),
                    ),
                    const SizedBox(height: 6),
                    Text(
                      'أدخل رقم هاتفك وكلمة المرور',
                      textAlign: TextAlign.center,
                      style: TextStyle(
                        fontSize: 13,
                        fontWeight: FontWeight.w400,
                        color: Colors.white.withOpacity(0.9),
                      ),
                    ),
                  ],
                ),
              ),

              // 📋 Form Section
              Expanded(
                child: SingleChildScrollView(
                  padding: const EdgeInsets.all(20),
                  child: Column(
                    children: [
                      const SizedBox(height: 32),

                      // 📱 Phone Field
                      _buildInputField(
                        controller: controller.phoneController,
                        hintText: '01012345678',
                        icon: Icons.phone_outlined,
                        keyboardType: TextInputType.phone,
                        textDirection: TextDirection.ltr,
                        maxLength: 11,
                        inputFormatters: [
                          FilteringTextInputFormatter.digitsOnly,
                          LengthLimitingTextInputFormatter(11),
                        ],
                      ),

                      const SizedBox(height: 16),

                      // 🔒 Password Field - كيبورد إنجليزي
                      Obx(() => _buildInputField(
                            controller: controller.passwordController,
                            hintText: 'كلمة المرور',
                            icon: Icons.lock_outline,
                            obscureText: controller.obscurePassword.value,
                            keyboardType: TextInputType.visiblePassword,
                            textDirection: TextDirection.ltr,
                            enableSuggestions: false,
                            autocorrect: false,
                            inputFormatters: [
                              FilteringTextInputFormatter.allow(
                                RegExp(
                                    r'[a-zA-Z0-9!@#$%^&*()_+\-=\[\]{};:"\\|,.<>/?~` ]'),
                              ),
                            ],
                            suffixIcon: IconButton(
                              icon: Icon(
                                controller.obscurePassword.value
                                    ? Icons.visibility_off_outlined
                                    : Icons.visibility_outlined,
                                color: Colors.grey[600],
                              ),
                              onPressed: () => controller.obscurePassword
                                  .value = !controller.obscurePassword.value,
                            ),
                          )),

                      const SizedBox(height: 12),

                      // ✅ رابط "نسيت كلمة المرور"
                      Align(
                        alignment: Alignment.centerLeft,
                        child: GestureDetector(
                          onTap: () {
                            // ✅ تأكد إن الـ ViewModel متسجل قبل التنقل
                            if (!Get.isRegistered<ForgotPasswordViewModel>()) {
                              Get.put(ForgotPasswordViewModel());
                            }
                            Get.find<ForgotPasswordViewModel>().clearAll();
                            Get.toNamed('/forgot-password');
                          },
                          child: Text(
                            'نسيت كلمة المرور؟',
                            style: TextStyle(
                              color: Get.theme.primaryColor,
                              fontSize: 13,
                              fontWeight: FontWeight.w600,
                              decoration: TextDecoration.underline,
                            ),
                          ),
                        ),
                      ),

                      const SizedBox(height: 24),
                    ],
                  ),
                ),
              ),

              _buildBottomActions(),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildInputField({
    required TextEditingController controller,
    required String hintText,
    required IconData icon,
    bool obscureText = false,
    Widget? suffixIcon,
    TextInputType? keyboardType,
    TextDirection? textDirection,
    int? maxLength,
    List<TextInputFormatter>? inputFormatters,
    bool enableSuggestions = true,
    bool autocorrect = true,
  }) {
    return TextField(
      controller: controller,
      obscureText: obscureText,
      keyboardType: keyboardType,
      textDirection: textDirection,
      maxLength: maxLength,
      inputFormatters: inputFormatters,
      enableSuggestions: enableSuggestions,
      autocorrect: autocorrect,
      style: const TextStyle(
        fontSize: 17,
        color: Colors.black,
        fontWeight: FontWeight.w400,
      ),
      decoration: InputDecoration(
        prefixIcon: Icon(icon, color: Colors.grey[600]),
        hintText: hintText,
        hintStyle: TextStyle(color: Colors.grey[400]),
        suffixIcon: suffixIcon,
        filled: true,
        fillColor: Colors.white,
        counterText: '',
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

  Widget _buildBottomActions() {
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
      child: Obx(
        () => Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            SizedBox(
              width: double.infinity,
              height: 52,
              child: ElevatedButton(
                onPressed: controller.isLoading.value ? null : controller.login,
                style: ElevatedButton.styleFrom(
                  backgroundColor: controller.isLoading.value
                      ? Colors.grey[300]
                      : Get.theme.primaryColor,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                  elevation: controller.isLoading.value ? 0 : 2,
                  shadowColor: Get.theme.primaryColor.withOpacity(0.3),
                ),
                child: controller.isLoading.value
                    ? const SizedBox(
                        height: 24,
                        width: 24,
                        child: CircularProgressIndicator(
                          strokeWidth: 2.5,
                          color: Colors.white,
                        ),
                      )
                    : const Text(
                        'دخول',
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
              onTap: () => Get.toNamed('/registration'),
              child: RichText(
                textAlign: TextAlign.center,
                text: TextSpan(
                  text: 'مش عندك حساب؟ ',
                  style: TextStyle(
                    fontWeight: FontWeight.w400,
                    color: Colors.grey[600],
                    fontSize: 14,
                  ),
                  children: [
                    TextSpan(
                      text: 'سجل برقم تليفونك',
                      style: TextStyle(
                        fontWeight: FontWeight.bold,
                        color: Get.theme.primaryColor,
                        decoration: TextDecoration.underline,
                      ),
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

//  =================================================

// // lib/views/login.dart
// import 'package:flutter/material.dart';
// import 'package:flutter/services.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/domain/loginViewModel.dart';

// class LoginScreen extends GetView<LoginViewModel> {
//   const LoginScreen({Key? key}) : super(key: key);

//   @override
//   Widget build(BuildContext context) {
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
//               // ✨ Header Section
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
//                           Icons.person_outline,
//                           size: 44,
//                           color: Get.theme.primaryColor,
//                         ),
//                       ),
//                     ),
//                     const SizedBox(height: 16),
//                     const Text(
//                       'تسجيل الدخول',
//                       style: TextStyle(
//                         fontSize: 24,
//                         fontWeight: FontWeight.bold,
//                         color: Colors.white,
//                       ),
//                     ),
//                     const SizedBox(height: 6),
//                     Text(
//                       'أدخل رقم هاتفك وكلمة المرور',
//                       textAlign: TextAlign.center,
//                       style: TextStyle(
//                         fontSize: 13,
//                         fontWeight: FontWeight.w400,
//                         color: Colors.white.withOpacity(0.9),
//                       ),
//                     ),
//                   ],
//                 ),
//               ),

//               // 📋 Form Section
//               Expanded(
//                 child: SingleChildScrollView(
//                   padding: const EdgeInsets.all(20),
//                   child: Column(
//                     children: [
//                       const SizedBox(height: 32),

//                       // 📱 Phone Field
//                       _buildInputField(
//                         controller: controller.phoneController,
//                         hintText: '01012345678',
//                         icon: Icons.phone_outlined,
//                         keyboardType: TextInputType.phone,
//                         textDirection: TextDirection.ltr,
//                         maxLength: 11,
//                         inputFormatters: [
//                           FilteringTextInputFormatter.digitsOnly,
//                           LengthLimitingTextInputFormatter(11),
//                         ],
//                       ),

//                       const SizedBox(height: 16),

//                       // 🔒 Password Field - ✅ كيبورد إنجليزي مفروض
//                       Obx(() => _buildInputField(
//                             controller: controller.passwordController,
//                             hintText: 'كلمة المرور',
//                             icon: Icons.lock_outline,
//                             obscureText: controller.obscurePassword.value,
//                             // ✅ إجبار الكيبورد على الإنجليزي
//                             keyboardType: TextInputType.visiblePassword,
//                             textDirection: TextDirection.ltr,
//                             enableSuggestions: false,
//                             autocorrect: false,
//                             inputFormatters: [
//                               // ✅ السماح بالحروف الإنجليزية والأرقام والرموز فقط
//                               FilteringTextInputFormatter.allow(
//                                 RegExp(
//                                     r'[a-zA-Z0-9!@#$%^&*()_+\-=\[\]{};:"\\|,.<>/?~` ]'),
//                               ),
//                             ],
//                             suffixIcon: IconButton(
//                               icon: Icon(
//                                 controller.obscurePassword.value
//                                     ? Icons.visibility_off_outlined
//                                     : Icons.visibility_outlined,
//                                 color: Colors.grey[600],
//                               ),
//                               onPressed: () => controller.obscurePassword
//                                   .value = !controller.obscurePassword.value,
//                             ),
//                           )),

//                       const SizedBox(height: 24),
//                     ],
//                   ),
//                 ),
//               ),

//               _buildBottomActions(),
//             ],
//           ),
//         ),
//       ),
//     );
//   }

//   // 🎨 Helper: Input Field موحد
//   Widget _buildInputField({
//     required TextEditingController controller,
//     required String hintText,
//     required IconData icon,
//     bool obscureText = false,
//     Widget? suffixIcon,
//     TextInputType? keyboardType,
//     TextDirection? textDirection,
//     int? maxLength,
//     List<TextInputFormatter>? inputFormatters,
//     bool enableSuggestions = true,
//     bool autocorrect = true,
//   }) {
//     return TextField(
//       controller: controller,
//       obscureText: obscureText,
//       keyboardType: keyboardType,
//       textDirection: textDirection,
//       maxLength: maxLength,
//       inputFormatters: inputFormatters,
//       enableSuggestions: enableSuggestions,
//       autocorrect: autocorrect,
//       style: const TextStyle(
//         fontSize: 17,
//         color: Colors.black,
//         fontWeight: FontWeight.w400,
//       ),
//       decoration: InputDecoration(
//         prefixIcon: Icon(icon, color: Colors.grey[600]),
//         hintText: hintText,
//         hintStyle: TextStyle(color: Colors.grey[400]),
//         suffixIcon: suffixIcon,
//         filled: true,
//         fillColor: Colors.white,
//         counterText: '',
//         contentPadding:
//             const EdgeInsets.symmetric(vertical: 16, horizontal: 12),
//         enabledBorder: OutlineInputBorder(
//           borderSide: BorderSide(
//             color: Colors.grey[300]!,
//             width: 1.5,
//           ),
//           borderRadius: BorderRadius.circular(12),
//         ),
//         focusedBorder: OutlineInputBorder(
//           borderSide: BorderSide(
//             color: Get.theme.primaryColor,
//             width: 2,
//           ),
//           borderRadius: BorderRadius.circular(12),
//         ),
//       ),
//     );
//   }

//   // 🎯 Helper: Bottom Actions
//   Widget _buildBottomActions() {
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
//       child: Obx(
//         () => Column(
//           mainAxisSize: MainAxisSize.min,
//           children: [
//             SizedBox(
//               width: double.infinity,
//               height: 52,
//               child: ElevatedButton(
//                 onPressed: controller.isLoading.value ? null : controller.login,
//                 style: ElevatedButton.styleFrom(
//                   backgroundColor: controller.isLoading.value
//                       ? Colors.grey[300]
//                       : Get.theme.primaryColor,
//                   shape: RoundedRectangleBorder(
//                     borderRadius: BorderRadius.circular(12),
//                   ),
//                   elevation: controller.isLoading.value ? 0 : 2,
//                   shadowColor: Get.theme.primaryColor.withOpacity(0.3),
//                 ),
//                 child: controller.isLoading.value
//                     ? const SizedBox(
//                         height: 24,
//                         width: 24,
//                         child: CircularProgressIndicator(
//                           strokeWidth: 2.5,
//                           color: Colors.white,
//                         ),
//                       )
//                     : const Text(
//                         'دخول',
//                         style: TextStyle(
//                           color: Colors.white,
//                           fontWeight: FontWeight.bold,
//                           fontSize: 16,
//                         ),
//                       ),
//               ),
//             ),
//             const SizedBox(height: 12),
//             GestureDetector(
//               onTap: () => Get.toNamed('/registration'),
//               child: RichText(
//                 textAlign: TextAlign.center,
//                 text: TextSpan(
//                   text: 'مش عندك حساب؟ ',
//                   style: TextStyle(
//                     fontWeight: FontWeight.w400,
//                     color: Colors.grey[600],
//                     fontSize: 14,
//                   ),
//                   children: [
//                     TextSpan(
//                       text: 'سجل برقم تليفونك',
//                       style: TextStyle(
//                         fontWeight: FontWeight.bold,
//                         color: Get.theme.primaryColor,
//                         decoration: TextDecoration.underline,
//                       ),
//                     ),
//                   ],
//                 ),
//               ),
//             ),
//           ],
//         ),
//       ),
//     );
//   }
// }
