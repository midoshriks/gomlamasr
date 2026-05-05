// lib/views/auth/verify_otp.dart
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/forgotPasswordViewModel.dart';

// ✅ Formatter يمنع الحروف العربية تماماً
final _englishOnlyFormatter = FilteringTextInputFormatter.allow(
  RegExp(r'[a-zA-Z0-9!@#$%^&*()_+\-=\[\]{};:"\\|,.<>/?~` ]'),
);

class VerifyOtpScreen extends StatelessWidget {
  const VerifyOtpScreen({Key? key}) : super(key: key);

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
                padding: const EdgeInsets.symmetric(vertical: 28),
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
                      decoration: const BoxDecoration(
                        shape: BoxShape.circle,
                        color: Colors.white,
                      ),
                      child: CircleAvatar(
                        radius: 36,
                        backgroundColor: Colors.grey[100],
                        child: Icon(Icons.verified_outlined,
                            size: 40, color: Get.theme.primaryColor),
                      ),
                    ),
                    const SizedBox(height: 14),
                    const Text(
                      'إدخال كود التحقق',
                      style: TextStyle(
                        fontSize: 22,
                        fontWeight: FontWeight.bold,
                        color: Colors.white,
                      ),
                    ),
                    const SizedBox(height: 6),
                    Obx(() => Padding(
                          padding: const EdgeInsets.symmetric(horizontal: 24),
                          child: Text(
                            vm.confirmationMessage.value.isNotEmpty
                                ? vm.confirmationMessage.value
                                : 'أدخل الكود الذي تلقيته',
                            textAlign: TextAlign.center,
                            style: TextStyle(
                              fontSize: 13,
                              color: Colors.white.withOpacity(0.9),
                            ),
                          ),
                        )),
                  ],
                ),
              ),

              // 📋 Form
              Expanded(
                child: SingleChildScrollView(
                  padding: const EdgeInsets.all(20),
                  child: Column(
                    children: [
                      const SizedBox(height: 20),

                      // ✅ لو المستخدم جه من الإيميل - محتاج يدخل رقم هاتفه
                      Obx(() => vm.selectedMethod.value == 'email'
                          ? Column(
                              children: [
                                Container(
                                  padding: const EdgeInsets.all(12),
                                  decoration: BoxDecoration(
                                    color: Colors.orange.shade50,
                                    borderRadius: BorderRadius.circular(10),
                                    border: Border.all(
                                        color: Colors.orange.shade200),
                                  ),
                                  child: Row(
                                    children: [
                                      Icon(Icons.info_outline,
                                          color: Colors.orange.shade700,
                                          size: 18),
                                      const SizedBox(width: 8),
                                      const Expanded(
                                        child: Text(
                                          'للتحقق، أدخل رقم هاتفك المسجل أيضاً',
                                          style: TextStyle(fontSize: 12),
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                                const SizedBox(height: 12),
                                _buildInputField(
                                  controller: vm.phoneController,
                                  hint: '01012345678',
                                  icon: Icons.phone_outlined,
                                  keyboardType: TextInputType.phone,
                                  textDirection: TextDirection.ltr,
                                  inputFormatters: [
                                    FilteringTextInputFormatter.digitsOnly,
                                    LengthLimitingTextInputFormatter(11),
                                  ],
                                ),
                                const SizedBox(height: 16),
                              ],
                            )
                          : const SizedBox.shrink()),

                      // ✅ حقل الكود (6 أرقام)
                      _buildOtpField(vm),

                      const SizedBox(height: 20),

                      Row(
                        children: [
                          const Expanded(child: Divider()),
                          Padding(
                            padding: const EdgeInsets.symmetric(horizontal: 12),
                            child: Text('كلمة المرور الجديدة',
                                style: TextStyle(color: Colors.grey[600])),
                          ),
                          const Expanded(child: Divider()),
                        ],
                      ),

                      const SizedBox(height: 20),

                      // ✅ كلمة المرور الجديدة - حقل مستقل إنجليزي فقط
                      Obx(() => _buildPasswordField(
                            controller: vm.passwordController,
                            hint: 'كلمة المرور الجديدة',
                            obscureText: vm.obscurePassword.value,
                            onToggle: () => vm.obscurePassword.value =
                                !vm.obscurePassword.value,
                          )),

                      const SizedBox(height: 16),

                      // ✅ تأكيد كلمة المرور - حقل مستقل إنجليزي فقط
                      Obx(() => _buildPasswordField(
                            controller: vm.passwordConfirmController,
                            hint: 'تأكيد كلمة المرور',
                            obscureText: vm.obscureConfirm.value,
                            onToggle: () => vm.obscureConfirm.value =
                                !vm.obscureConfirm.value,
                          )),

                      const SizedBox(height: 24),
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

  // ✅ حقل الباسورد المستقل - إنجليزي فقط بكل الطرق
  Widget _buildPasswordField({
    required TextEditingController controller,
    required String hint,
    required bool obscureText,
    required VoidCallback onToggle,
  }) {
    return TextField(
      controller: controller,
      // ✅ الطريقة 1: keyboardType بيفتح كيبورد password
      keyboardType: TextInputType.visiblePassword,
      // ✅ الطريقة 2: اتجاه الكتابة من شمال لليمين
      textDirection: TextDirection.ltr,
      // ✅ الطريقة 3: إيقاف الاقتراحات والتصحيح
      enableSuggestions: false,
      autocorrect: false,
      obscureText: obscureText,
      // ✅ الطريقة 4: inputFormatters يمنع العربي على مستوى الـ input
      inputFormatters: [_englishOnlyFormatter],
      style: const TextStyle(
        fontSize: 17,
        color: Colors.black,
        fontWeight: FontWeight.w400,
      ),
      decoration: InputDecoration(
        prefixIcon: Icon(Icons.lock_outline, color: Colors.grey[600]),
        hintText: hint,
        hintStyle: TextStyle(color: Colors.grey[400]),
        suffixIcon: IconButton(
          icon: Icon(
            obscureText
                ? Icons.visibility_off_outlined
                : Icons.visibility_outlined,
            color: Colors.grey[600],
          ),
          onPressed: onToggle,
        ),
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

  // ✅ حقل الكود OTP
  Widget _buildOtpField(ForgotPasswordViewModel vm) {
    return TextField(
      controller: vm.codeController,
      keyboardType: TextInputType.number,
      textAlign: TextAlign.center,
      textDirection: TextDirection.ltr,
      maxLength: 6,
      inputFormatters: [
        FilteringTextInputFormatter.digitsOnly,
        LengthLimitingTextInputFormatter(6),
      ],
      style: const TextStyle(
        fontSize: 28,
        fontWeight: FontWeight.bold,
        letterSpacing: 12,
        color: Colors.black,
        fontFamily: 'monospace',
      ),
      decoration: InputDecoration(
        hintText: '000000',
        hintStyle: TextStyle(
          color: Colors.grey[300],
          fontSize: 28,
          letterSpacing: 12,
        ),
        counterText: '',
        filled: true,
        fillColor: Colors.white,
        contentPadding:
            const EdgeInsets.symmetric(vertical: 20, horizontal: 16),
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

  // ✅ حقل عادي (للهاتف فقط هنا)
  Widget _buildInputField({
    required TextEditingController controller,
    required String hint,
    required IconData icon,
    TextInputType? keyboardType,
    TextDirection? textDirection,
    List<TextInputFormatter>? inputFormatters,
  }) {
    return TextField(
      controller: controller,
      keyboardType: keyboardType,
      textDirection: textDirection,
      inputFormatters: inputFormatters,
      style: const TextStyle(fontSize: 17, color: Colors.black),
      decoration: InputDecoration(
        prefixIcon: Icon(icon, color: Colors.grey[600]),
        hintText: hint,
        hintStyle: TextStyle(color: Colors.grey[400]),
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
                      vm.isLoading.value ? null : () => vm.resetPassword(),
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
                              strokeWidth: 2.5, color: Colors.white),
                        )
                      : const Text(
                          'تغيير كلمة المرور',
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
                  'لم يصلك الكود؟ إرسال مرة أخرى',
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
