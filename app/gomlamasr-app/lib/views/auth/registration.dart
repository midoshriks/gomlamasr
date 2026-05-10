// lib/views/registration.dart
import 'dart:io';

import 'package:account_picker/account_picker.dart';
import 'package:collection/collection.dart';
import 'package:file_picker/file_picker.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:flutter/services.dart';
import 'package:intl_phone_field/intl_phone_field.dart';
import 'package:gomlamasr/domain/locationViewModel.dart';
import 'package:gomlamasr/domain/registrationViewModel.dart';

class RegistrationScreen extends StatefulWidget {
  const RegistrationScreen({Key? key}) : super(key: key);

  @override
  State<RegistrationScreen> createState() => _RegistrationScreenState();
}

class _RegistrationScreenState extends State<RegistrationScreen> {
  late final RegistrationViewModel controller;
  late final LocationViewModel locationViewModel;

  // ✅ حالة قسم العنوان (collapsible)
  bool _isAddressExpanded = false;

  @override
  void initState() {
    super.initState();
    controller = Get.find<RegistrationViewModel>();

    // ✅ مسح الحقول كل ما ندخل الشاشة
    controller.clearFields();

    // ✅ تحميل المحافظات والمدن
    if (Get.isRegistered<LocationViewModel>()) {
      locationViewModel = Get.find<LocationViewModel>();
    } else {
      locationViewModel = Get.put(LocationViewModel());
    }
    locationViewModel.fetchStates();

    // ✅ قراءة كود المتجر من Google Play
    WidgetsBinding.instance.addPostFrameCallback((_) {
      controller.getInstallReferrerData(controller.storeCodeController);
    });
  }

  Future<void> _pickImage() async {
    try {
      FilePickerResult? result = await FilePicker.platform.pickFiles(
        type: FileType.image,
        allowCompression: true,
      );

      if (result != null && result.files.single.path != null) {
        controller.selectedImagePath.value = result.files.single.path!;
      }
    } catch (e) {
      debugPrint('❌ خطأ: $e');
      Get.snackbar(
        'خطأ',
        'فشل اختيار الصورة',
        snackPosition: SnackPosition.BOTTOM,
        backgroundColor: Colors.red.shade100,
        colorText: Colors.red.shade900,
      );
    }
  }

  // ✅ جلب الإيميل من حسابات الجهاز (Android only)
  Future<void> _pickEmailFromDevice() async {
    try {
      // ✅ الـ package شغالة على Android فقط
      if (!kIsWeb && Platform.isAndroid) {
        // ✅ الـ return type بقى nullable في النسخ الجديدة
        final EmailResult? emailResult = await AccountPicker.emailHint();

        // ✅ لو المستخدم لغى الاختيار، emailResult هيكون null
        if (emailResult == null) {
          return;
        }

        final email = emailResult.email;
        if (email != null && email.isNotEmpty) {
          controller.emailController.text = email;
          // Get.snackbar(
          //   'تم',
          //   'تم اختيار البريد الإلكتروني',
          //   snackPosition: SnackPosition.BOTTOM,
          //   backgroundColor: Colors.green.withOpacity(0.2),
          //   colorText: Colors.black,
          //   duration: const Duration(seconds: 2),
          // );
        }
      } else {
        Get.snackbar(
          'غير متاح',
          'هذه الميزة متاحة على Android فقط',
          snackPosition: SnackPosition.BOTTOM,
        );
      }
    } catch (e) {
      debugPrint('❌ Error picking email: $e');
      // ✅ ممكن يحصل error لو المستخدم لغى الاختيار - ده طبيعي
      if (e.toString().contains('cancelled') ||
          e.toString().contains('canceled')) {
        return; // مش محتاج نعرض error
      }
      Get.snackbar(
        'خطأ',
        'تعذر جلب البريد الإلكتروني',
        snackPosition: SnackPosition.BOTTOM,
      );
    }
  }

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
          // ✅ استخدام AutofillGroup عشان الـ autofill يشتغل على كل الحقول
          body: AutofillGroup(
            child: Column(
              children: [
                // ✨ Header Section
                Container(
                  width: double.infinity,
                  padding: const EdgeInsets.symmetric(vertical: 24),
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
                      Text(
                        'enter_mobile_number'.tr,
                        style: const TextStyle(
                          fontSize: 24,
                          fontWeight: FontWeight.bold,
                          color: Colors.white,
                        ),
                      ),
                      const SizedBox(height: 6),
                      Text(
                        'verification_notice'.tr,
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
                        const SizedBox(height: 8),

                        // 🖼️ صورة دائرية
                        Obx(() => _buildCircularImagePicker()),

                        const SizedBox(height: 24),

                        // 👤 Name Field
                        _buildInputField(
                          controller: controller.nameController,
                          hintText: 'الاسم',
                          icon: Icons.person_outline,
                          autofillHints: const [AutofillHints.name],
                        ),

                        const SizedBox(height: 16),

                        // 📱 Phone Field
                        Directionality(
                          textDirection: TextDirection.ltr,
                          child: IntlPhoneField(
                            decoration: _phoneFieldDecoration(),
                            initialCountryCode: 'EG',
                            flagsButtonPadding:
                                const EdgeInsets.only(left: 8, right: 4),
                            dropdownIconPosition: IconPosition.trailing,
                            disableLengthCheck: true,
                            style: const TextStyle(
                              fontSize: 17,
                              fontWeight: FontWeight.w400,
                              color: Colors.black,
                              height: 1.3,
                            ),
                            keyboardType: TextInputType.phone,
                            inputFormatters: [
                              FilteringTextInputFormatter.digitsOnly,
                              LengthLimitingTextInputFormatter(11),
                            ],
                            onChanged: (phone) {
                              String number = phone.number;
                              if (number.startsWith('0')) {
                                number = number.substring(1);
                              }
                              String formatted = '${phone.countryCode}$number';
                              controller.setPhoneInternational(formatted);
                            },
                          ),
                        ),

                        const SizedBox(height: 16),

                        // 📱 Phone 2 Field (optional)
                        _buildInputField(
                          controller: controller.phone2Controller,
                          hintText: 'رقم هاتف إضافي (اختياري)',
                          icon: Icons.phone_android_outlined,
                          keyboardType: TextInputType.phone,
                          inputFormatters: [
                            FilteringTextInputFormatter.digitsOnly,
                            LengthLimitingTextInputFormatter(11),
                          ],
                        ),

                        const SizedBox(height: 16),

                        // 📧 Email Field with autofill + account picker button
                        _buildEmailField(),

                        const SizedBox(height: 16),

                        // 🔒 Password - ✅ كيبورد إنجليزي مفروض
                        Obx(() => _buildInputField(
                              controller: controller.passwordController,
                              hintText: 'كلمة المرور',
                              icon: Icons.lock_outline,
                              obscureText: controller.obscurePassword.value,
                              keyboardType: TextInputType.visiblePassword,
                              textDirection: TextDirection.ltr,
                              enableSuggestions: false,
                              autocorrect: false,
                              inputFormatters: _englishOnlyFormatters(),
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

                        const SizedBox(height: 16),

                        // 🔒 Confirm Password - ✅ كيبورد إنجليزي مفروض
                        Obx(() => _buildInputField(
                              controller: controller.passwordConfirmController,
                              hintText: 'تأكيد كلمة المرور',
                              icon: Icons.lock_outline,
                              obscureText: controller.obscureConfirm.value,
                              keyboardType: TextInputType.visiblePassword,
                              textDirection: TextDirection.ltr,
                              enableSuggestions: false,
                              autocorrect: false,
                              inputFormatters: _englishOnlyFormatters(),
                              suffixIcon: IconButton(
                                icon: Icon(
                                  controller.obscureConfirm.value
                                      ? Icons.visibility_off_outlined
                                      : Icons.visibility_outlined,
                                  color: Colors.grey[600],
                                ),
                                onPressed: () => controller.obscureConfirm
                                    .value = !controller.obscureConfirm.value,
                              ),
                            )),

                        const SizedBox(height: 10),

                        // 🏪 Store Code (conditional)
                        Obx(
                          () => controller.hideStoreInput.value
                              ? const SizedBox.shrink()
                              : Column(
                                  children: [
                                    const SizedBox(height: 24),
                                    _buildSectionTitle(
                                        'your_favorite_store_code'.tr),
                                    const SizedBox(height: 12),
                                    _buildInputField(
                                      controller:
                                          controller.storeCodeController,
                                      hintText: '...1234',
                                      icon: Icons.store_outlined,
                                      keyboardType: TextInputType.number,
                                      textAlign: TextAlign.left,
                                      maxLength: 10,
                                      inputFormatters: [
                                        FilteringTextInputFormatter.digitsOnly,
                                        LengthLimitingTextInputFormatter(10),
                                      ],
                                    ),
                                  ],
                                ),
                        ),

                        const SizedBox(height: 20),

                        // ✅ قسم العنوان (collapsible)
                        _buildAddressSection(),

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
      ),
    );
  }

  // ✅ Formatters لإجبار الإدخال الإنجليزي في الـ password
  List<TextInputFormatter> _englishOnlyFormatters() {
    return [
      FilteringTextInputFormatter.allow(
        RegExp(r'[a-zA-Z0-9!@#$%^&*()_+\-=\[\]{};:"\\|,.<>/?~` ]'),
      ),
    ];
  }

  // ✅ قسم العنوان (collapsible)
  Widget _buildAddressSection() {
    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: Colors.grey[300]!, width: 1.5),
      ),
      child: ClipRRect(
        borderRadius: BorderRadius.circular(14),
        child: Theme(
          // ✅ إزالة الـ default divider
          data: Theme.of(context).copyWith(
            dividerColor: Colors.transparent,
          ),
          child: ExpansionTile(
            initiallyExpanded: _isAddressExpanded,
            tilePadding:
                const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
            childrenPadding: const EdgeInsets.fromLTRB(16, 0, 16, 16),
            leading: Icon(
              Icons.location_on_outlined,
              color: Get.theme.primaryColor,
            ),
            title: const Text(
              'بيانات العنوان',
              style: TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.bold,
                color: Colors.black87,
              ),
            ),
            subtitle: Text(
              'اختياري',
              style: TextStyle(
                fontSize: 12,
                color: Colors.grey[600],
              ),
            ),
            onExpansionChanged: (expanded) {
              setState(() {
                _isAddressExpanded = expanded;
              });
            },
            children: [
              const SizedBox(height: 8),

              // 🗺️ State Dropdown
              _buildStateDropdown(),

              const SizedBox(height: 12),

              // 🏙️ City Dropdown
              _buildCityDropdown(),

              const SizedBox(height: 12),

              // 🛣️ Street
              _buildInputField(
                controller: controller.streetController,
                hintText: 'الشارع',
                icon: Icons.location_on_outlined,
                autofillHints: const [AutofillHints.streetAddressLine1],
              ),

              const SizedBox(height: 12),

              // 🏠 Home + Flat (side by side)
              Row(
                children: [
                  Expanded(
                    child: _buildInputField(
                      controller: controller.homeController,
                      hintText: 'رقم المنزل',
                      icon: Icons.home_outlined,
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: _buildInputField(
                      controller: controller.flatController,
                      hintText: 'رقم الشقة',
                      icon: Icons.apartment_outlined,
                    ),
                  ),
                ],
              ),

              const SizedBox(height: 12),

              // 📝 Note
              _buildInputField(
                controller: controller.noteController,
                hintText: 'ملاحظات',
                icon: Icons.note_outlined,
              ),
            ],
          ),
        ),
      ),
    );
  }

  // ✅ حقل الإيميل مع autofill + زرار اختيار من الجهاز
  Widget _buildEmailField() {
    return TextField(
      controller: controller.emailController,
      keyboardType: TextInputType.emailAddress,
      textAlign: TextAlign.left,
      textDirection: TextDirection.ltr,
      // ✅ Autofill للإيميل
      autofillHints: const [AutofillHints.email, AutofillHints.username],
      style: const TextStyle(
        fontSize: 17,
        color: Colors.black,
        fontWeight: FontWeight.w400,
      ),
      decoration: InputDecoration(
        prefixIcon: Icon(Icons.email_outlined, color: Colors.grey[600]),
        hintText: 'البريد الإلكتروني',
        hintStyle: TextStyle(color: Colors.grey[400]),
        // ✅ زرار اختيار الإيميل من حسابات الجهاز
        suffixIcon: IconButton(
          icon: Icon(
            Icons.account_circle_outlined,
            color: Get.theme.primaryColor,
          ),
          tooltip: 'اختر من حسابات الجهاز',
          onPressed: _pickEmailFromDevice,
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

  // 🎨 Helper: Section Title
  Widget _buildSectionTitle(String title) {
    return Align(
      alignment: Alignment.centerRight,
      child: Text(
        title,
        style: const TextStyle(
          fontSize: 16,
          fontWeight: FontWeight.bold,
          color: Colors.black87,
        ),
      ),
    );
  }

  // 🎨 Helper: Phone Field Decoration
  InputDecoration _phoneFieldDecoration() {
    return InputDecoration(
      prefixIcon: const Icon(Icons.phone_outlined, color: Colors.grey),
      hintText: '010...',
      hintStyle: TextStyle(
        color: Colors.grey[400],
        fontWeight: FontWeight.w300,
      ),
      filled: true,
      fillColor: Colors.white,
      contentPadding: const EdgeInsets.symmetric(vertical: 16, horizontal: 12),
      enabledBorder: OutlineInputBorder(
        borderSide: BorderSide(color: Colors.grey[300]!, width: 1.5),
        borderRadius: BorderRadius.circular(12),
      ),
      focusedBorder: OutlineInputBorder(
        borderSide: BorderSide(color: Get.theme.primaryColor, width: 2),
        borderRadius: BorderRadius.circular(12),
      ),
      counterText: '',
    );
  }

  // 🗺️ State Dropdown
  Widget _buildStateDropdown() {
    return Obx(() {
      final isLoading = locationViewModel.loading.value;
      final states = locationViewModel.states.toList();

      if (isLoading) {
        return const SizedBox(
          height: 56,
          child: Center(child: CircularProgressIndicator(strokeWidth: 2)),
        );
      }

      if (states.isEmpty) {
        return const SizedBox.shrink();
      }

      return DropdownButtonFormField<int>(
        value: controller.selectedStateId.value,
        isExpanded: true,
        decoration: _dropdownDecoration(
          hintText: 'المحافظة',
          icon: Icons.map_outlined,
        ),
        items: states
            .map((s) => DropdownMenuItem<int>(
                  value: s.id,
                  child: Text(s.nameAr, textDirection: TextDirection.rtl),
                ))
            .toList(),
        onChanged: (val) {
          controller.selectedStateId.value = val;
          final state = states.firstWhereOrNull((s) => s.id == val);
          final cities = state?.cities ?? [];
          controller.selectedCityId.value =
              cities.isNotEmpty ? cities.first.id : null;
        },
      );
    });
  }

  // 🏙️ City Dropdown
  Widget _buildCityDropdown() {
    return Obx(() {
      final stateId = controller.selectedStateId.value;
      if (stateId == null) return const SizedBox.shrink();

      final state =
          locationViewModel.states.firstWhereOrNull((s) => s.id == stateId);
      final cities = state?.cities ?? [];

      if (cities.isEmpty) return const SizedBox.shrink();

      return DropdownButtonFormField<int>(
        value: controller.selectedCityId.value,
        isExpanded: true,
        decoration: _dropdownDecoration(
          hintText: 'المدينة',
          icon: Icons.location_city_outlined,
        ),
        items: cities
            .map((c) => DropdownMenuItem<int>(
                  value: c.id,
                  child: Text(c.nameAr, textDirection: TextDirection.rtl),
                ))
            .toList(),
        onChanged: (val) {
          controller.selectedCityId.value = val;
        },
      );
    });
  }

  // 🎨 Helper: Dropdown Decoration
  InputDecoration _dropdownDecoration({
    required String hintText,
    required IconData icon,
  }) {
    return InputDecoration(
      prefixIcon: Icon(icon, color: Colors.grey[600]),
      hintText: hintText,
      hintStyle: TextStyle(color: Colors.grey[400]),
      filled: true,
      fillColor: Colors.white,
      contentPadding: const EdgeInsets.symmetric(vertical: 14, horizontal: 12),
      enabledBorder: OutlineInputBorder(
        borderSide: BorderSide(color: Colors.grey[300]!, width: 1.5),
        borderRadius: BorderRadius.circular(12),
      ),
      focusedBorder: OutlineInputBorder(
        borderSide: BorderSide(color: Get.theme.primaryColor, width: 2),
        borderRadius: BorderRadius.circular(12),
      ),
    );
  }

  // 🎨 Helper: Input Field
  Widget _buildInputField({
    required TextEditingController controller,
    required String hintText,
    required IconData icon,
    bool obscureText = false,
    Widget? suffixIcon,
    TextInputType? keyboardType,
    TextAlign textAlign = TextAlign.right,
    TextDirection? textDirection,
    int? maxLength,
    List<TextInputFormatter>? inputFormatters,
    List<String>? autofillHints,
    bool enableSuggestions = true,
    bool autocorrect = true,
  }) {
    return TextField(
      controller: controller,
      obscureText: obscureText,
      keyboardType: keyboardType,
      textAlign: textAlign,
      textDirection: textDirection,
      maxLength: maxLength,
      inputFormatters: inputFormatters,
      autofillHints: autofillHints,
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

  // 🖼️ Helper: صورة دائرية
  Widget _buildCircularImagePicker() {
    return GestureDetector(
      onTap: _pickImage,
      child: Stack(
        alignment: Alignment.center,
        children: [
          Container(
            width: 120,
            height: 120,
            decoration: BoxDecoration(
              shape: BoxShape.circle,
              color: Colors.white,
              border: Border.all(
                color: controller.selectedImagePath.value != null
                    ? Get.theme.primaryColor
                    : Colors.grey[300]!,
                width: 3,
              ),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withOpacity(0.08),
                  blurRadius: 10,
                  spreadRadius: 2,
                ),
              ],
            ),
            child: controller.selectedImagePath.value != null
                ? ClipOval(
                    child: Image.file(
                      File(controller.selectedImagePath.value!),
                      fit: BoxFit.cover,
                      width: 120,
                      height: 120,
                    ),
                  )
                : Icon(
                    Icons.add_a_photo,
                    size: 40,
                    color: Colors.grey[400],
                  ),
          ),
          if (controller.selectedImagePath.value != null)
            Positioned(
              top: 0,
              right: 0,
              child: GestureDetector(
                onTap: () => controller.selectedImagePath.value = null,
                child: Container(
                  padding: const EdgeInsets.all(6),
                  decoration: BoxDecoration(
                    color: Get.theme.primaryColor,
                    shape: BoxShape.circle,
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withOpacity(0.2),
                        blurRadius: 4,
                      ),
                    ],
                  ),
                  child: const Icon(
                    Icons.close,
                    color: Colors.white,
                    size: 16,
                  ),
                ),
              ),
            ),
        ],
      ),
    );
  }

  // 🎯 Helper: Bottom Actions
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
                onPressed:
                    controller.isLoading.value ? null : controller.sendPhone,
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
                    : Text(
                        'continue'.tr,
                        style: const TextStyle(
                          color: Colors.white,
                          fontWeight: FontWeight.bold,
                          fontSize: 16,
                        ),
                      ),
              ),
            ),
            const SizedBox(height: 12),
            GestureDetector(
              onTap: () {
                Get.toNamed('/login');
              },
              child: RichText(
                textAlign: TextAlign.center,
                text: TextSpan(
                  text: 'عندك حساب بالفعل؟ ',
                  style: TextStyle(
                    fontWeight: FontWeight.w400,
                    color: Colors.grey[600],
                    fontSize: 14,
                  ),
                  children: [
                    TextSpan(
                      text: 'تسجيل الدخول',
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
            const SizedBox(height: 8),
            RichText(
              textAlign: TextAlign.center,
              text: TextSpan(
                text: '${'agree_continue'.tr} ',
                style: TextStyle(
                  fontWeight: FontWeight.w400,
                  color: Colors.grey[500],
                  fontSize: 11,
                ),
                children: [
                  TextSpan(
                    text: 'terms_of_use'.tr,
                    style: TextStyle(
                      decoration: TextDecoration.underline,
                      fontWeight: FontWeight.w600,
                      color: Get.theme.primaryColor,
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}

// ========= ASSETS CODE =============
// // lib/views/registration.dart
// import 'dart:io';

// import 'package:collection/collection.dart';
// import 'package:file_picker/file_picker.dart';
// import 'package:flutter/material.dart';
// import 'package:get/get.dart';
// import 'package:flutter/services.dart';
// import 'package:intl_phone_field/intl_phone_field.dart';
// import 'package:gomlamasr/domain/locationViewModel.dart';
// import 'package:gomlamasr/domain/registrationViewModel.dart';

// class RegistrationScreen extends StatefulWidget {
//   const RegistrationScreen({Key? key}) : super(key: key);

//   @override
//   State<RegistrationScreen> createState() => _RegistrationScreenState();
// }

// class _RegistrationScreenState extends State<RegistrationScreen> {
//   late final RegistrationViewModel controller;
//   late final LocationViewModel locationViewModel;

//   @override
//   void initState() {
//     super.initState();
//     controller = Get.find<RegistrationViewModel>();

//     // ✅ مسح الحقول كل ما ندخل الشاشة (أهم تعديل)
//     controller.clearFields();

//     // ✅ تحميل المحافظات والمدن
//     if (Get.isRegistered<LocationViewModel>()) {
//       locationViewModel = Get.find<LocationViewModel>();
//     } else {
//       locationViewModel = Get.put(LocationViewModel());
//     }
//     locationViewModel.fetchStates();

//     // ✅ قراءة كود المتجر من Google Play
//     WidgetsBinding.instance.addPostFrameCallback((_) {
//       controller.getInstallReferrerData(controller.storeCodeController);
//     });
//   }

//   Future<void> _pickImage() async {
//     try {
//       FilePickerResult? result = await FilePicker.platform.pickFiles(
//         type: FileType.image,
//         allowCompression: true,
//       );

//       if (result != null && result.files.single.path != null) {
//         controller.selectedImagePath.value = result.files.single.path!;
//       }
//     } catch (e) {
//       debugPrint('❌ خطأ: $e');
//       Get.snackbar(
//         'خطأ',
//         'فشل اختيار الصورة',
//         snackPosition: SnackPosition.BOTTOM,
//         backgroundColor: Colors.red.shade100,
//         colorText: Colors.red.shade900,
//       );
//     }
//   }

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
//                 padding: const EdgeInsets.symmetric(vertical: 24),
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
//                     Text(
//                       'enter_mobile_number'.tr,
//                       style: const TextStyle(
//                         fontSize: 24,
//                         fontWeight: FontWeight.bold,
//                         color: Colors.white,
//                       ),
//                     ),
//                     const SizedBox(height: 6),
//                     Text(
//                       'verification_notice'.tr,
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
//                       const SizedBox(height: 8),

//                       // 🖼️ صورة دائرية
//                       Obx(() => _buildCircularImagePicker()),

//                       const SizedBox(height: 24),

//                       // 👤 Name Field
//                       _buildInputField(
//                         controller: controller.nameController,
//                         hintText: 'الاسم',
//                         icon: Icons.person_outline,
//                       ),

//                       const SizedBox(height: 16),

//                       // 📱 Phone Field
//                       Directionality(
//                         textDirection: TextDirection.ltr,
//                         child: IntlPhoneField(
//                           decoration: _phoneFieldDecoration(),
//                           initialCountryCode: 'EG',
//                           flagsButtonPadding:
//                               const EdgeInsets.only(left: 8, right: 4),
//                           dropdownIconPosition: IconPosition.trailing,
//                           disableLengthCheck: true,
//                           style: const TextStyle(
//                             fontSize: 17,
//                             fontWeight: FontWeight.w400,
//                             color: Colors.black,
//                             height: 1.3,
//                           ),
//                           keyboardType: TextInputType.phone,
//                           inputFormatters: [
//                             FilteringTextInputFormatter.digitsOnly,
//                             LengthLimitingTextInputFormatter(11),
//                           ],
//                           onChanged: (phone) {
//                             String number = phone.number;
//                             if (number.startsWith('0')) {
//                               number = number.substring(1);
//                             }
//                             String formatted = '${phone.countryCode}$number';
//                             controller.setPhoneInternational(formatted);
//                           },
//                         ),
//                       ),

//                       const SizedBox(height: 16),

//                       // 📱 Phone 2 Field (optional)
//                       _buildInputField(
//                         controller: controller.phone2Controller,
//                         hintText: 'رقم هاتف إضافي (اختياري)',
//                         icon: Icons.phone_android_outlined,
//                         keyboardType: TextInputType.phone,
//                         inputFormatters: [
//                           FilteringTextInputFormatter.digitsOnly,
//                           LengthLimitingTextInputFormatter(11),
//                         ],
//                       ),

//                       const SizedBox(height: 16),

//                       // 📧 Email Field (required)
//                       _buildInputField(
//                         controller: controller.emailController,
//                         hintText: 'البريد الإلكتروني',
//                         icon: Icons.email_outlined,
//                         keyboardType: TextInputType.emailAddress,
//                         textAlign: TextAlign.left,
//                       ),

//                       const SizedBox(height: 16),

//                       // 🔒 Password
//                       Obx(() => _buildInputField(
//                             controller: controller.passwordController,
//                             hintText: 'كلمة المرور',
//                             icon: Icons.lock_outline,
//                             obscureText: controller.obscurePassword.value,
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

//                       const SizedBox(height: 16),

//                       // 🔒 Confirm Password
//                       Obx(() => _buildInputField(
//                             controller: controller.passwordConfirmController,
//                             hintText: 'تأكيد كلمة المرور',
//                             icon: Icons.lock_outline,
//                             obscureText: controller.obscureConfirm.value,
//                             suffixIcon: IconButton(
//                               icon: Icon(
//                                 controller.obscureConfirm.value
//                                     ? Icons.visibility_off_outlined
//                                     : Icons.visibility_outlined,
//                                 color: Colors.grey[600],
//                               ),
//                               onPressed: () => controller.obscureConfirm.value =
//                                   !controller.obscureConfirm.value,
//                             ),
//                           )),

//                       // ✅ قسم العنوان
//                       const SizedBox(height: 24),
//                       _buildSectionTitle('بيانات العنوان (اختياري)'),
//                       const SizedBox(height: 12),

//                       // 🗺️ State Dropdown
//                       _buildStateDropdown(),

//                       const SizedBox(height: 16),

//                       // 🏙️ City Dropdown
//                       _buildCityDropdown(),

//                       const SizedBox(height: 16),

//                       // 🛣️ Street
//                       _buildInputField(
//                         controller: controller.streetController,
//                         hintText: 'الشارع',
//                         icon: Icons.location_on_outlined,
//                       ),

//                       const SizedBox(height: 16),

//                       // 🏠 Home + Flat (side by side)
//                       Row(
//                         children: [
//                           Expanded(
//                             child: _buildInputField(
//                               controller: controller.homeController,
//                               hintText: 'رقم المنزل',
//                               icon: Icons.home_outlined,
//                             ),
//                           ),
//                           const SizedBox(width: 12),
//                           Expanded(
//                             child: _buildInputField(
//                               controller: controller.flatController,
//                               hintText: 'رقم الشقة',
//                               icon: Icons.apartment_outlined,
//                             ),
//                           ),
//                         ],
//                       ),

//                       const SizedBox(height: 16),

//                       // 📝 Note
//                       _buildInputField(
//                         controller: controller.noteController,
//                         hintText: 'ملاحظات',
//                         icon: Icons.note_outlined,
//                       ),

//                       // 🏪 Store Code (conditional)
//                       Obx(() => controller.hideStoreInput.value
//                           ? const SizedBox.shrink()
//                           : Column(
//                               children: [
//                                 const SizedBox(height: 24),
//                                 _buildSectionTitle(
//                                     'your_favorite_store_code'.tr),
//                                 const SizedBox(height: 12),
//                                 _buildInputField(
//                                   controller: controller.storeCodeController,
//                                   hintText: '...1234',
//                                   icon: Icons.store_outlined,
//                                   keyboardType: TextInputType.number,
//                                   textAlign: TextAlign.left,
//                                   maxLength: 10,
//                                   inputFormatters: [
//                                     FilteringTextInputFormatter.digitsOnly,
//                                     LengthLimitingTextInputFormatter(10),
//                                   ],
//                                 ),
//                               ],
//                             )),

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

//   // 🎨 Helper: Section Title
//   Widget _buildSectionTitle(String title) {
//     return Align(
//       alignment: Alignment.centerRight,
//       child: Text(
//         title,
//         style: const TextStyle(
//           fontSize: 16,
//           fontWeight: FontWeight.bold,
//           color: Colors.black87,
//         ),
//       ),
//     );
//   }

//   // 🎨 Helper: Phone Field Decoration
//   InputDecoration _phoneFieldDecoration() {
//     return InputDecoration(
//       prefixIcon: const Icon(Icons.phone_outlined, color: Colors.grey),
//       hintText: '010...',
//       hintStyle: TextStyle(
//         color: Colors.grey[400],
//         fontWeight: FontWeight.w300,
//       ),
//       filled: true,
//       fillColor: Colors.white,
//       contentPadding: const EdgeInsets.symmetric(vertical: 16, horizontal: 12),
//       enabledBorder: OutlineInputBorder(
//         borderSide: BorderSide(color: Colors.grey[300]!, width: 1.5),
//         borderRadius: BorderRadius.circular(12),
//       ),
//       focusedBorder: OutlineInputBorder(
//         borderSide: BorderSide(color: Get.theme.primaryColor, width: 2),
//         borderRadius: BorderRadius.circular(12),
//       ),
//       counterText: '',
//     );
//   }

//   // 🗺️ Helper: State Dropdown
//   Widget _buildStateDropdown() {
//     return Obx(() {
//       final isLoading = locationViewModel.loading.value;
//       final states = locationViewModel.states;

//       if (isLoading) {
//         return const SizedBox(
//           height: 56,
//           child: Center(child: CircularProgressIndicator(strokeWidth: 2)),
//         );
//       }

//       if (states.isEmpty) {
//         return const SizedBox.shrink();
//       }

//       return DropdownButtonFormField<int>(
//         value: controller.selectedStateId.value,
//         isExpanded: true,
//         decoration: _dropdownDecoration(
//           hintText: 'المحافظة',
//           icon: Icons.map_outlined,
//         ),
//         items: states
//             .map((s) => DropdownMenuItem<int>(
//                   value: s.id,
//                   child: Text(s.nameAr, textDirection: TextDirection.rtl),
//                 ))
//             .toList(),
//         onChanged: (val) {
//           controller.selectedStateId.value = val;
//           // reset المدينة لما المحافظة تتغير
//           final state =
//               locationViewModel.states.firstWhereOrNull((s) => s.id == val);
//           final cities = state?.cities ?? [];
//           controller.selectedCityId.value =
//               cities.isNotEmpty ? cities.first.id : null;
//         },
//       );
//     });
//   }

//   // 🏙️ Helper: City Dropdown
//   Widget _buildCityDropdown() {
//     return Obx(() {
//       final stateId = controller.selectedStateId.value;
//       if (stateId == null) return const SizedBox.shrink();

//       final state =
//           locationViewModel.states.firstWhereOrNull((s) => s.id == stateId);
//       final cities = state?.cities ?? [];

//       if (cities.isEmpty) return const SizedBox.shrink();

//       return DropdownButtonFormField<int>(
//         value: controller.selectedCityId.value,
//         isExpanded: true,
//         decoration: _dropdownDecoration(
//           hintText: 'المدينة',
//           icon: Icons.location_city_outlined,
//         ),
//         items: cities
//             .map((c) => DropdownMenuItem<int>(
//                   value: c.id,
//                   child: Text(c.nameAr, textDirection: TextDirection.rtl),
//                 ))
//             .toList(),
//         onChanged: (val) {
//           controller.selectedCityId.value = val;
//         },
//       );
//     });
//   }

//   // 🎨 Helper: Dropdown Decoration
//   InputDecoration _dropdownDecoration({
//     required String hintText,
//     required IconData icon,
//   }) {
//     return InputDecoration(
//       prefixIcon: Icon(icon, color: Colors.grey[600]),
//       hintText: hintText,
//       hintStyle: TextStyle(color: Colors.grey[400]),
//       filled: true,
//       fillColor: Colors.white,
//       contentPadding: const EdgeInsets.symmetric(vertical: 16, horizontal: 12),
//       enabledBorder: OutlineInputBorder(
//         borderSide: BorderSide(color: Colors.grey[300]!, width: 1.5),
//         borderRadius: BorderRadius.circular(12),
//       ),
//       focusedBorder: OutlineInputBorder(
//         borderSide: BorderSide(color: Get.theme.primaryColor, width: 2),
//         borderRadius: BorderRadius.circular(12),
//       ),
//     );
//   }

//   // 🎨 Helper: Input Field
//   Widget _buildInputField({
//     required TextEditingController controller,
//     required String hintText,
//     required IconData icon,
//     bool obscureText = false,
//     Widget? suffixIcon,
//     TextInputType? keyboardType,
//     TextAlign textAlign = TextAlign.right,
//     int? maxLength,
//     List<TextInputFormatter>? inputFormatters,
//   }) {
//     return TextField(
//       controller: controller,
//       obscureText: obscureText,
//       keyboardType: keyboardType,
//       textAlign: textAlign,
//       maxLength: maxLength,
//       inputFormatters: inputFormatters,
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

//   // 🖼️ Helper: صورة دائرية
//   Widget _buildCircularImagePicker() {
//     return GestureDetector(
//       onTap: _pickImage,
//       child: Stack(
//         alignment: Alignment.center,
//         children: [
//           Container(
//             width: 120,
//             height: 120,
//             decoration: BoxDecoration(
//               shape: BoxShape.circle,
//               color: Colors.white,
//               border: Border.all(
//                 color: controller.selectedImagePath.value != null
//                     ? Get.theme.primaryColor
//                     : Colors.grey[300]!,
//                 width: 3,
//               ),
//               boxShadow: [
//                 BoxShadow(
//                   color: Colors.black.withOpacity(0.08),
//                   blurRadius: 10,
//                   spreadRadius: 2,
//                 ),
//               ],
//             ),
//             child: controller.selectedImagePath.value != null
//                 ? ClipOval(
//                     child: Image.file(
//                       File(controller.selectedImagePath.value!),
//                       fit: BoxFit.cover,
//                       width: 120,
//                       height: 120,
//                     ),
//                   )
//                 : Icon(
//                     Icons.add_a_photo,
//                     size: 40,
//                     color: Colors.grey[400],
//                   ),
//           ),
//           if (controller.selectedImagePath.value != null)
//             Positioned(
//               top: 0,
//               right: 0,
//               child: GestureDetector(
//                 onTap: () => controller.selectedImagePath.value = null,
//                 child: Container(
//                   padding: const EdgeInsets.all(6),
//                   decoration: BoxDecoration(
//                     color: Get.theme.primaryColor,
//                     shape: BoxShape.circle,
//                     boxShadow: [
//                       BoxShadow(
//                         color: Colors.black.withOpacity(0.2),
//                         blurRadius: 4,
//                       ),
//                     ],
//                   ),
//                   child: const Icon(
//                     Icons.close,
//                     color: Colors.white,
//                     size: 16,
//                   ),
//                 ),
//               ),
//             ),
//         ],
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
//                 onPressed:
//                     controller.isLoading.value ? null : controller.sendPhone,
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
//                     : Text(
//                         'continue'.tr,
//                         style: const TextStyle(
//                           color: Colors.white,
//                           fontWeight: FontWeight.bold,
//                           fontSize: 16,
//                         ),
//                       ),
//               ),
//             ),
//             const SizedBox(height: 12),
//             GestureDetector(
//               onTap: () {
//                 Get.toNamed('/login');
//               },
//               child: RichText(
//                 textAlign: TextAlign.center,
//                 text: TextSpan(
//                   text: 'عندك حساب بالفعل؟ ',
//                   style: TextStyle(
//                     fontWeight: FontWeight.w400,
//                     color: Colors.grey[600],
//                     fontSize: 14,
//                   ),
//                   children: [
//                     TextSpan(
//                       text: 'تسجيل الدخول',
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
//             const SizedBox(height: 8),
//             RichText(
//               textAlign: TextAlign.center,
//               text: TextSpan(
//                 text: '${'agree_continue'.tr} ',
//                 style: TextStyle(
//                   fontWeight: FontWeight.w400,
//                   color: Colors.grey[500],
//                   fontSize: 11,
//                 ),
//                 children: [
//                   TextSpan(
//                     text: 'terms_of_use'.tr,
//                     style: TextStyle(
//                       decoration: TextDecoration.underline,
//                       fontWeight: FontWeight.w600,
//                       color: Get.theme.primaryColor,
//                     ),
//                   ),
//                 ],
//               ),
//             ),
//           ],
//         ),
//       ),
//     );
//   }
// }
