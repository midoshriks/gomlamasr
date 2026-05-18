import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:image_picker/image_picker.dart';
import 'dart:io';
import 'package:collection/collection.dart';
import 'package:gomlamasr/domain/locationViewModel.dart';
import 'package:gomlamasr/domain/registrationViewModel.dart';
import 'package:gomlamasr/models/customer_repo_impl.dart';
import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/models/dto/customer_dto.dart';

class UserPage extends StatefulWidget {
  const UserPage({super.key});

  @override
  State<UserPage> createState() => _UserPageState();
}

class _UserPageState extends State<UserPage> {
  CustomerDto? customer;
  bool isEditing = false;
  bool isLoading = false;
  File? selectedImage;
  final ImagePicker _picker = ImagePicker();

  late final CustomerLocalStorage _localStorage;
  late final CustomerRepoImpl _customerRepo;
  late final LocationViewModel _locationVM;

  // Controllers
  final nameController = TextEditingController();
  final phoneController = TextEditingController();
  final phone2Controller = TextEditingController();
  final emailController = TextEditingController();
  final streetController = TextEditingController();
  final homeController = TextEditingController();
  final flatController = TextEditingController();
  final noteController = TextEditingController();

  int? _selectedStateId;
  int? _selectedCityId;

  @override
  void initState() {
    super.initState();
    _localStorage = Get.find<CustomerLocalStorage>();
    _customerRepo = Get.find<CustomerRepoImpl>();

    if (Get.isRegistered<LocationViewModel>()) {
      _locationVM = Get.find<LocationViewModel>();
    } else {
      _locationVM = Get.put(LocationViewModel());
    }
    if (_locationVM.states.isEmpty) {
      _locationVM.fetchStates();
    }

    _loadCustomer();
  }

  @override
  void dispose() {
    nameController.dispose();
    phoneController.dispose();
    phone2Controller.dispose();
    emailController.dispose();
    streetController.dispose();
    homeController.dispose();
    flatController.dispose();
    noteController.dispose();
    super.dispose();
  }

  Future<void> _loadCustomer() async {
    final local = _localStorage.getCustomer();
    if (local == null) {
      setState(() {});
      return;
    }

    setState(() {
      customer = local;
      _fillControllersFromCustomer(local);
    });

    if (local.token != null && local.token!.isNotEmpty) {
      try {
        final res = await _customerRepo.getProfile(token: local.token!);
        final customerJson = res['customer'];
        if (customerJson is Map<String, dynamic>) {
          customerJson['token'] = local.token;
          final updated = CustomerDto.fromJson(customerJson);
          await _localStorage.saveCustomer(updated);
          if (Get.isRegistered<RegistrationViewModel>()) {
            Get.find<RegistrationViewModel>().profileUpdated.value++;
          }
          if (mounted) {
            setState(() {
              customer = updated;
              _fillControllersFromCustomer(updated);
            });
          }
        }
      } catch (e) {
        print('❌ Error refreshing profile: $e');
      }
    }
  }

  void _fillControllersFromCustomer(CustomerDto c) {
    nameController.text = c.name ?? '';
    phoneController.text = c.phone;
    phone2Controller.text = c.phone2 ?? '';
    emailController.text = c.email ?? '';
    streetController.text = c.street ?? '';
    homeController.text = c.home ?? '';
    flatController.text = c.flat ?? '';
    noteController.text = c.note ?? '';
    _selectedStateId = c.stateId;
    _selectedCityId = c.cityId;
  }

  Future<void> _pickImage() async {
    try {
      final XFile? image = await _picker.pickImage(
        source: ImageSource.gallery,
        maxWidth: 1024,
        maxHeight: 1024,
        imageQuality: 85,
      );

      if (image != null) {
        setState(() {
          selectedImage = File(image.path);
        });
      }
    } catch (e) {
      print('❌ Error picking image: $e');
      Get.snackbar('خطأ', 'حدث خطأ أثناء اختيار الصورة',
          snackPosition: SnackPosition.BOTTOM);
    }
  }

  bool _isValidEmail(String email) {
    if (email.isEmpty) return true;
    final regex = RegExp(r'^[\w\.-]+@[\w\.-]+\.\w+$');
    return regex.hasMatch(email);
  }

  Future<void> _saveEdits() async {
    if (customer == null) return;

    final token = customer!.token;
    if (token == null || token.isEmpty) {
      Get.snackbar('خطأ', 'انتهت الجلسة، من فضلك سجل دخول مرة أخرى',
          snackPosition: SnackPosition.BOTTOM);
      return;
    }

    final email = emailController.text.trim();
    if (email.isNotEmpty && !_isValidEmail(email)) {
      Get.snackbar('خطأ', 'البريد الإلكتروني غير صحيح',
          snackPosition: SnackPosition.BOTTOM);
      return;
    }

    setState(() {
      isLoading = true;
    });

    try {
      final res = await _customerRepo.updateProfile(
        token: token,
        name: nameController.text.trim(),
        email: email.isEmpty ? null : email,
        phone2: phone2Controller.text.trim(),
        stateId: _selectedStateId,
        cityId: _selectedCityId,
        street: streetController.text.trim(),
        home: homeController.text.trim(),
        flat: flatController.text.trim(),
        note: noteController.text.trim(),
        imagePath: selectedImage?.path,
      );

      print('✅ Update response: $res');

      final customerJson = res['customer'];
      if (customerJson is Map<String, dynamic>) {
        customerJson['token'] = token;
        final updated = CustomerDto.fromJson(customerJson);
        await _localStorage.saveCustomer(updated);
        if (Get.isRegistered<RegistrationViewModel>()) {
          Get.find<RegistrationViewModel>().profileUpdated.value++;
        }
        setState(() {
          customer = updated;
          _fillControllersFromCustomer(updated);
          isEditing = false;
          selectedImage = null;
        });

        Get.snackbar(
          "تم الحفظ",
          res['message']?.toString() ?? "تم تحديث بياناتك بنجاح ✅",
          snackPosition: SnackPosition.BOTTOM,
          backgroundColor: Colors.green.withOpacity(0.2),
          colorText: Colors.black,
        );
      } else {
        final errors = res['errors'];
        String message = 'حدث خطأ أثناء تحديث البيانات';
        if (errors is Map && errors.isNotEmpty) {
          final firstError = errors.values.first;
          if (firstError is List && firstError.isNotEmpty) {
            message = firstError[0].toString();
          }
        } else if (res['message'] != null) {
          message = res['message'].toString();
        } else if (res['error'] != null) {
          message = res['error'].toString();
        }

        Get.snackbar(
          "خطأ",
          message,
          snackPosition: SnackPosition.BOTTOM,
          backgroundColor: Colors.red.withOpacity(0.2),
          colorText: Colors.black,
        );
      }
    } catch (e) {
      print('❌ General error: $e');
      Get.snackbar(
        "خطأ",
        "حدث خطأ غير متوقع",
        snackPosition: SnackPosition.BOTTOM,
      );
    } finally {
      if (mounted) {
        setState(() {
          isLoading = false;
        });
      }
    }
  }

  Future<void> _logout() async {
    if (Get.isRegistered<RegistrationViewModel>()) {
      final registrationVM = Get.find<RegistrationViewModel>();
      await registrationVM.logout();
    }
  }

  // 🟢 بطاقة معلومات
  Widget _buildInfoCard({
    required IconData icon,
    required String label,
    required String value,
    Color iconColor = Colors.blueAccent,
  }) {
    if (value.isEmpty || value == '-') return const SizedBox.shrink();
    return Card(
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      margin: const EdgeInsets.symmetric(vertical: 6),
      child: Padding(
        padding: const EdgeInsets.symmetric(vertical: 14, horizontal: 16),
        child: Row(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Icon(icon, color: iconColor, size: 28),
            const SizedBox(width: 16),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    label,
                    style: const TextStyle(
                        fontWeight: FontWeight.bold, fontSize: 15),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    value,
                    style: const TextStyle(fontSize: 16, color: Colors.black87),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildTextField({
    required TextEditingController controller,
    required String label,
    IconData? icon,
    TextInputType type = TextInputType.text,
    bool enabled = true,
    TextAlign textAlign = TextAlign.right,
  }) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: TextField(
        controller: controller,
        keyboardType: type,
        enabled: enabled,
        textAlign: textAlign,
        style: const TextStyle(fontSize: 16, color: Colors.black87),
        cursorColor: Colors.blueAccent,
        decoration: InputDecoration(
          labelText: label,
          labelStyle: const TextStyle(color: Colors.grey),
          prefixIcon:
              icon != null ? Icon(icon, color: Colors.blueAccent) : null,
          filled: true,
          fillColor: enabled ? Colors.white : Colors.grey.shade100,
          contentPadding:
              const EdgeInsets.symmetric(vertical: 14, horizontal: 12),
          enabledBorder: OutlineInputBorder(
            borderRadius: BorderRadius.circular(12),
            borderSide: const BorderSide(color: Colors.grey, width: 1),
          ),
          focusedBorder: OutlineInputBorder(
            borderRadius: BorderRadius.circular(12),
            borderSide: const BorderSide(color: Colors.blueAccent, width: 1.5),
          ),
          disabledBorder: OutlineInputBorder(
            borderRadius: BorderRadius.circular(12),
            borderSide: BorderSide(color: Colors.grey.shade300, width: 1),
          ),
        ),
      ),
    );
  }

  // 🗺️ State Dropdown - بيلف على states و loading observables
  Widget _buildStateDropdown() {
    return Obx(() {
      // ✅ هنا في observables حقيقية (loading + states)
      if (_locationVM.loading.value) {
        return const Padding(
          padding: EdgeInsets.symmetric(vertical: 8),
          child: SizedBox(
            height: 56,
            child: Center(child: CircularProgressIndicator(strokeWidth: 2)),
          ),
        );
      }

      final states = _locationVM.states.toList(); // ✅ read observable
      if (states.isEmpty) return const SizedBox.shrink();

      return Padding(
        padding: const EdgeInsets.symmetric(vertical: 8),
        child: DropdownButtonFormField<int>(
          value: _selectedStateId,
          isExpanded: true,
          decoration: _dropdownDecoration(
            label: 'المحافظة',
            icon: Icons.map_outlined,
          ),
          items: states
              .map((s) => DropdownMenuItem<int>(
                    value: s.id,
                    child: Text(s.nameAr, textDirection: TextDirection.rtl),
                  ))
              .toList(),
          onChanged: (val) {
            setState(() {
              _selectedStateId = val;
              final state = states.firstWhereOrNull((s) => s.id == val);
              final cities = state?.cities ?? [];
              _selectedCityId = cities.isNotEmpty ? cities.first.id : null;
            });
          },
        ),
      );
    });
  }

  // 🏙️ City Dropdown - مش محتاج Obx لأنه معتمد على _selectedStateId (setState)
  Widget _buildCityDropdown() {
    final stateId = _selectedStateId;
    if (stateId == null) return const SizedBox.shrink();

    final state = _locationVM.states.firstWhereOrNull((s) => s.id == stateId);
    final cities = state?.cities ?? [];
    if (cities.isEmpty) return const SizedBox.shrink();

    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: DropdownButtonFormField<int>(
        value: _selectedCityId,
        isExpanded: true,
        decoration: _dropdownDecoration(
          label: 'المدينة',
          icon: Icons.location_city_outlined,
        ),
        items: cities
            .map((c) => DropdownMenuItem<int>(
                  value: c.id,
                  child: Text(c.nameAr, textDirection: TextDirection.rtl),
                ))
            .toList(),
        onChanged: (val) {
          setState(() {
            _selectedCityId = val;
          });
        },
      ),
    );
  }

  InputDecoration _dropdownDecoration({
    required String label,
    required IconData icon,
  }) {
    return InputDecoration(
      labelText: label,
      labelStyle: const TextStyle(color: Colors.grey),
      prefixIcon: Icon(icon, color: Colors.blueAccent),
      filled: true,
      fillColor: Colors.white,
      contentPadding: const EdgeInsets.symmetric(vertical: 14, horizontal: 12),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(12),
        borderSide: const BorderSide(color: Colors.grey, width: 1),
      ),
      focusedBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(12),
        borderSide: const BorderSide(color: Colors.blueAccent, width: 1.5),
      ),
    );
  }

  String _buildAddressText() {
    final parts = <String>[];
    if (customer!.stateName != null && customer!.stateName!.isNotEmpty) {
      parts.add(customer!.stateName!);
    }
    if (customer!.cityName != null && customer!.cityName!.isNotEmpty) {
      parts.add(customer!.cityName!);
    }
    if (customer!.street != null && customer!.street!.isNotEmpty) {
      parts.add('شارع ${customer!.street}');
    }
    if (customer!.home != null && customer!.home!.isNotEmpty) {
      parts.add('منزل ${customer!.home}');
    }
    if (customer!.flat != null && customer!.flat!.isNotEmpty) {
      parts.add('شقة ${customer!.flat}');
    }
    return parts.isEmpty ? '-' : parts.join('، ');
  }

  @override
  Widget build(BuildContext context) {
    if (customer == null) {
      return const Scaffold(
        body: Center(child: CircularProgressIndicator()),
      );
    }

    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle(
        statusBarColor: Get.theme.primaryColor,
        statusBarIconBrightness: Brightness.light,
      ),
      child: SafeArea(
        child: Scaffold(
          backgroundColor: Get.theme.colorScheme.onBackground,
          appBar: CustomAppBar(
            title: "الملف الشخصي",
            backgroundColor: Get.theme.colorScheme.background,
            textColor: Colors.black87,
            centerTitle: true,
            bottomHeight: 0,
            borderRadius: 0,
            showBackButton: false,
            elevation: 4.0,
            shadowColor: const Color(0xFFDBDBDB),
            actions: [
              IconButton(
                icon: Icon(isEditing ? Icons.close : Icons.edit,
                    color: Colors.grey),
                onPressed: () {
                  setState(() {
                    isEditing = !isEditing;
                    if (!isEditing) {
                      _fillControllersFromCustomer(customer!);
                      selectedImage = null;
                    }
                  });
                },
              ),
            ],
          ),
          body: RefreshIndicator(
            onRefresh: _loadCustomer,
            child: ListView(
              padding: const EdgeInsets.all(16),
              children: [
                const SizedBox(height: 20),

                // صورة المستخدم
                Center(
                  child: Stack(
                    children: [
                      Container(
                        decoration: BoxDecoration(
                          shape: BoxShape.circle,
                          boxShadow: [
                            BoxShadow(
                              color: Colors.black26,
                              blurRadius: 8,
                              offset: Offset(0, 4),
                            )
                          ],
                        ),
                        child: CircleAvatar(
                          radius: 55,
                          backgroundColor: Colors.white,
                          backgroundImage: selectedImage != null
                              ? FileImage(selectedImage!) as ImageProvider
                              : (customer!.imageUrl != null &&
                                      customer!.imageUrl!.isNotEmpty)
                                  ? NetworkImage(customer!.imageUrl!)
                                  : const AssetImage('assets/images/user.png')
                                      as ImageProvider,
                        ),
                      ),
                      if (isEditing)
                        Positioned(
                          bottom: 0,
                          right: 0,
                          child: GestureDetector(
                            onTap: _pickImage,
                            child: Container(
                              padding: const EdgeInsets.all(8),
                              decoration: BoxDecoration(
                                color: Get.theme.primaryColor,
                                shape: BoxShape.circle,
                                boxShadow: [
                                  BoxShadow(
                                    color: Colors.black26,
                                    blurRadius: 4,
                                    offset: Offset(0, 2),
                                  )
                                ],
                              ),
                              child: const Icon(
                                Icons.camera_alt,
                                color: Colors.white,
                                size: 20,
                              ),
                            ),
                          ),
                        ),
                    ],
                  ),
                ),

                const SizedBox(height: 20),

                if (!isEditing) ...[
                  Center(
                    child: Text(
                      customer!.name ?? "مستخدم بدون اسم",
                      style: const TextStyle(
                        fontSize: 22,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ),
                  const SizedBox(height: 16),
                  _buildInfoCard(
                    icon: Icons.phone,
                    label: "رقم الهاتف",
                    value: customer!.phone,
                  ),
                  _buildInfoCard(
                    icon: Icons.phone_android,
                    label: "رقم إضافي",
                    value: customer!.phone2 ?? '',
                  ),
                  _buildInfoCard(
                    icon: Icons.email_outlined,
                    label: "البريد الإلكتروني",
                    value: customer!.email ?? '',
                    iconColor: Colors.deepOrange,
                  ),
                  _buildInfoCard(
                    icon: Icons.location_on,
                    label: "العنوان",
                    value: _buildAddressText(),
                    iconColor: Colors.green,
                  ),
                  _buildInfoCard(
                    icon: Icons.note_alt_outlined,
                    label: "ملاحظات",
                    value: customer!.note ?? '',
                    iconColor: Colors.purple,
                  ),
                ] else ...[
                  _buildTextField(
                      controller: nameController,
                      label: "الاسم",
                      icon: Icons.person),
                  _buildTextField(
                    controller: phoneController,
                    label: "رقم الهاتف",
                    icon: Icons.phone,
                    type: TextInputType.phone,
                    enabled: false,
                  ),
                  _buildTextField(
                      controller: phone2Controller,
                      label: "رقم إضافي",
                      icon: Icons.phone_android,
                      type: TextInputType.phone),
                  _buildTextField(
                    controller: emailController,
                    label: "البريد الإلكتروني",
                    icon: Icons.email_outlined,
                    type: TextInputType.emailAddress,
                    textAlign: TextAlign.left,
                  ),
                  const SizedBox(height: 12),
                  const Align(
                    alignment: Alignment.centerRight,
                    child: Text(
                      'العنوان',
                      style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.bold,
                        color: Colors.black87,
                      ),
                    ),
                  ),
                  _buildStateDropdown(),
                  _buildCityDropdown(),
                  _buildTextField(
                      controller: streetController,
                      label: "الشارع",
                      icon: Icons.location_on),
                  _buildTextField(
                      controller: homeController,
                      label: "المنزل",
                      icon: Icons.home),
                  _buildTextField(
                      controller: flatController,
                      label: "الشقة",
                      icon: Icons.apartment),
                  _buildTextField(
                      controller: noteController,
                      label: "ملاحظات",
                      icon: Icons.note_alt_outlined),
                  const SizedBox(height: 20),
                  OutlinedButton.icon(
                    onPressed: isLoading ? null : _saveEdits,
                    icon: isLoading
                        ? const SizedBox(
                            width: 20,
                            height: 20,
                            child: CircularProgressIndicator(
                              strokeWidth: 2,
                              color: Colors.green,
                            ),
                          )
                        : const Icon(Icons.save, color: Colors.green),
                    label: Text(
                      isLoading ? "جاري الحفظ..." : "حفظ التعديلات",
                      style: const TextStyle(
                          color: Colors.green, fontWeight: FontWeight.bold),
                    ),
                    style: OutlinedButton.styleFrom(
                      side: const BorderSide(color: Colors.green, width: 1.5),
                      minimumSize: const Size.fromHeight(50),
                      shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(14)),
                    ),
                  ),
                ],

                const SizedBox(height: 30),

                OutlinedButton.icon(
                  onPressed: _logout,
                  icon: const Icon(Icons.logout, color: Colors.redAccent),
                  label: const Text(
                    "تسجيل الخروج",
                    style: TextStyle(
                        color: Colors.redAccent,
                        fontWeight: FontWeight.bold,
                        fontSize: 16),
                  ),
                  style: OutlinedButton.styleFrom(
                    side: const BorderSide(color: Colors.redAccent, width: 1.5),
                    minimumSize: const Size.fromHeight(50),
                    shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(14)),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
// ==============================================================

// import 'package:flutter/material.dart';
// import 'package:flutter/services.dart';
// import 'package:get/get.dart'
//     hide FormData, MultipartFile; // ✅ نخفي FormData و MultipartFile من GetX
// import 'package:dio/dio.dart'; // ✅ نستخدم Dio بدل GetX
// import 'package:image_picker/image_picker.dart';
// import 'dart:io';
// import 'package:gomlamasr/views/login.dart';
// import 'package:gomlamasr/domain/registrationViewModel.dart';
// import 'package:shared_preferences/shared_preferences.dart';
// import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
// import 'package:gomlamasr/views/registration.dart';
// import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
// import 'package:gomlamasr/models/dto/customer_dto.dart';

// class UserPage extends StatefulWidget {
//   const UserPage({super.key});

//   @override
//   State<UserPage> createState() => _UserPageState();
// }

// class _UserPageState extends State<UserPage> {
//   CustomerDto? customer;
//   bool isEditing = false;
//   bool isLoading = false;
//   File? selectedImage; // ✅ الصورة المختارة
//   final ImagePicker _picker = ImagePicker(); // ✅ ImagePicker

//   // Controllers
//   final nameController = TextEditingController();
//   final phoneController = TextEditingController();
//   final phone2Controller = TextEditingController();
//   final streetController = TextEditingController();
//   final homeController = TextEditingController();
//   final flatController = TextEditingController();
//   final noteController = TextEditingController();

//   // ✅ Dio مع تهيئة مباشرة
//   late final Dio _dio = Dio(
//     BaseOptions(baseUrl: 'https://uat-api.gomlamasr.com/api'),
//   )..interceptors.add(
//       InterceptorsWrapper(
//         onRequest: (options, handler) {
//           options.queryParameters = {
//             ...?options.queryParameters,
//             'db': Environment.environment == 'pro' ? 'pro' : 'uat',
//           };
//           handler.next(options);
//         },
//       ),
//     );

//   @override
//   void initState() {
//     super.initState();
//     _loadCustomer();
//   }

//   Future<void> _loadCustomer() async {
//     final prefs = await SharedPreferences.getInstance();
//     final storage = CustomerLocalStorage(sharedPreferences: prefs);
//     setState(() {
//       customer = storage.getCustomer();
//       if (customer != null) {
//         nameController.text = customer!.name ?? '';
//         phoneController.text = customer!.phone;
//         phone2Controller.text = customer!.phone2 ?? '';
//         streetController.text = customer!.street ?? '';
//         homeController.text = customer!.home ?? '';
//         flatController.text = customer!.flat ?? '';
//         noteController.text = customer!.note ?? '';
//       }
//     });
//   }

//   // ✅ اختيار الصورة
//   Future<void> _pickImage() async {
//     try {
//       final XFile? image = await _picker.pickImage(
//         source: ImageSource.gallery,
//         maxWidth: 1024,
//         maxHeight: 1024,
//         imageQuality: 85,
//       );

//       if (image != null) {
//         setState(() {
//           selectedImage = File(image.path);
//         });
//       }
//     } catch (e) {
//       print('❌ Error picking image: $e');
//       Get.snackbar('خطأ', 'حدث خطأ أثناء اختيار الصورة',
//           snackPosition: SnackPosition.BOTTOM);
//     }
//   }

//   Future<void> _saveEdits() async {
//     if (customer == null) return;

//     setState(() {
//       isLoading = true;
//     });

//     try {
//       // ✅ تجهيز FormData لإرسال الصورة
//       FormData formData = FormData.fromMap({
//         'phone': phoneController.text.trim(),
//         'name': nameController.text.trim(),
//         'phone_2': phone2Controller.text.trim(),
//         'street': streetController.text.trim(),
//         'home': homeController.text.trim(),
//         'flat': flatController.text.trim(),
//         'note': noteController.text.trim(),
//       });

//       // ✅ إضافة الصورة لو موجودة
//       if (selectedImage != null) {
//         formData.files.add(MapEntry(
//           'image',
//           await MultipartFile.fromFile(
//             selectedImage!.path,
//             filename: 'profile_${DateTime.now().millisecondsSinceEpoch}.jpg',
//           ),
//         ));
//       }

//       // ✅ إرسال التعديلات للـ API
//       final response = await _dio.post(
//         '/customers/create',
//         data: formData,
//       );

//       print('✅ Update response: ${response.data}');

//       if (response.statusCode == 200 && response.data is Map) {
//         final updatedData = response.data['data'] as Map<String, dynamic>;

//         // ✅ تحديث البيانات المحلية
//         final updated = customer!.copyWith(
//           name: updatedData['name'],
//           phone: updatedData['phone'],
//           phone2: updatedData['phone_2'],
//           street: updatedData['street'],
//           home: updatedData['home'],
//           flat: updatedData['flat'],
//           note: updatedData['note'],
//           imageUrl: updatedData['image_url'], // ✅ الصورة الجديدة
//         );

//         final prefs = await SharedPreferences.getInstance();
//         final storage = CustomerLocalStorage(sharedPreferences: prefs);
//         await storage.saveCustomer(updated);

//         setState(() {
//           customer = updated;
//           isEditing = false;
//           selectedImage = null; // ✅ مسح الصورة المختارة
//         });

//         Get.snackbar(
//           "تم الحفظ",
//           response.data['message'] ?? "تم تحديث بياناتك بنجاح ✅",
//           snackPosition: SnackPosition.BOTTOM,
//           backgroundColor: Colors.green.withOpacity(0.2),
//           colorText: Colors.black,
//         );
//       }
//     } on DioException catch (e) {
//       print('❌ Error updating profile: ${e.response?.data}');

//       String message = 'حدث خطأ أثناء تحديث البيانات';
//       if (e.response?.data != null && e.response!.data is Map) {
//         final responseData = e.response!.data;
//         if (responseData['message'] != null) {
//           message = responseData['message'].toString();
//         }
//       }

//       Get.snackbar(
//         "خطأ",
//         message,
//         snackPosition: SnackPosition.BOTTOM,
//         backgroundColor: Colors.red.withOpacity(0.2),
//         colorText: Colors.black,
//       );
//     } catch (e) {
//       print('❌ General error: $e');
//       Get.snackbar(
//         "خطأ",
//         "حدث خطأ غير متوقع",
//         snackPosition: SnackPosition.BOTTOM,
//       );
//     } finally {
//       setState(() {
//         isLoading = false;
//       });
//     }
//   }

//   Future<void> _logout() async {
//     // ✅ استخدام RegistrationViewModel للـ logout
//     if (Get.isRegistered<RegistrationViewModel>()) {
//       final registrationVM = Get.find<RegistrationViewModel>();
//       await registrationVM.logout();
//     } else {
//       // ✅ fallback لو مش registered
//       final prefs = await SharedPreferences.getInstance();
//       final storage = CustomerLocalStorage(sharedPreferences: prefs);
//       await storage.clear();

//       Get.snackbar("تم تسجيل الخروج", "تم حذف بيانات المستخدم بنجاح",
//           snackPosition: SnackPosition.BOTTOM);

//       Get.offAll(() => const LoginScreen());
//     }
//   }

//   // 🟢 بطاقة معلومات المستخدم
//   Widget _buildInfoCard({
//     required IconData icon,
//     required String label,
//     required String value,
//     Color iconColor = Colors.blueAccent,
//   }) {
//     if (value.isEmpty) return const SizedBox.shrink();
//     return Card(
//       elevation: 2,
//       shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
//       margin: const EdgeInsets.symmetric(vertical: 6),
//       child: Padding(
//         padding: const EdgeInsets.symmetric(vertical: 14, horizontal: 16),
//         child: Row(
//           crossAxisAlignment: CrossAxisAlignment.start,
//           children: [
//             Icon(icon, color: iconColor, size: 28),
//             const SizedBox(width: 16),
//             Expanded(
//               child: Column(
//                 crossAxisAlignment: CrossAxisAlignment.start,
//                 children: [
//                   Text(
//                     label,
//                     style: const TextStyle(
//                         fontWeight: FontWeight.bold, fontSize: 15),
//                   ),
//                   const SizedBox(height: 4),
//                   Text(
//                     value,
//                     style: const TextStyle(fontSize: 16, color: Colors.black87),
//                   ),
//                 ],
//               ),
//             ),
//           ],
//         ),
//       ),
//     );
//   }

//   // 🟢 حقل نصي للتعديل
//   Widget _buildTextField({
//     required TextEditingController controller,
//     required String label,
//     IconData? icon,
//     TextInputType type = TextInputType.text,
//   }) {
//     return Padding(
//       padding: const EdgeInsets.symmetric(vertical: 8),
//       child: TextField(
//         controller: controller,
//         keyboardType: type,
//         style: const TextStyle(fontSize: 16, color: Colors.black87),
//         cursorColor: Colors.blueAccent,
//         decoration: InputDecoration(
//           labelText: label,
//           labelStyle: const TextStyle(color: Colors.grey),
//           prefixIcon:
//               icon != null ? Icon(icon, color: Colors.blueAccent) : null,
//           filled: true,
//           fillColor: Colors.white,
//           contentPadding:
//               const EdgeInsets.symmetric(vertical: 14, horizontal: 12),
//           enabledBorder: OutlineInputBorder(
//             borderRadius: BorderRadius.circular(12),
//             borderSide: const BorderSide(color: Colors.grey, width: 1),
//           ),
//           focusedBorder: OutlineInputBorder(
//             borderRadius: BorderRadius.circular(12),
//             borderSide: const BorderSide(color: Colors.blueAccent, width: 1.5),
//           ),
//         ),
//       ),
//     );
//   }

//   @override
//   Widget build(BuildContext context) {
//     if (customer == null) {
//       return const Scaffold(
//         body: Center(child: CircularProgressIndicator()),
//       );
//     }

//     return AnnotatedRegion<SystemUiOverlayStyle>(
//       value: SystemUiOverlayStyle(
//         statusBarColor: Get.theme.primaryColor,
//         statusBarIconBrightness: Brightness.light,
//       ),
//       child: SafeArea(
//         child: Scaffold(
//           backgroundColor: Get.theme.colorScheme.onBackground,
//           appBar: CustomAppBar(
//             title: "الملف الشخصي",
//             backgroundColor: Get.theme.colorScheme.background,
//             textColor: Colors.black87,
//             centerTitle: true,
//             bottomHeight: 0,
//             borderRadius: 0,
//             showBackButton: false,
//             elevation: 4.0,
//             shadowColor: const Color(0xFFDBDBDB),
//             actions: [
//               IconButton(
//                 icon: Icon(isEditing ? Icons.close : Icons.edit,
//                     color: Colors.grey),
//                 onPressed: () {
//                   setState(() {
//                     isEditing = !isEditing;
//                   });
//                 },
//               ),
//             ],
//           ),
//           body: RefreshIndicator(
//             onRefresh: _loadCustomer,
//             child: ListView(
//               padding: const EdgeInsets.all(16),
//               children: [
//                 const SizedBox(height: 20),

//                 // صورة المستخدم مع ظل خفيف
//                 Center(
//                   child: Stack(
//                     children: [
//                       Container(
//                         decoration: BoxDecoration(
//                           shape: BoxShape.circle,
//                           boxShadow: [
//                             BoxShadow(
//                               color: Colors.black26,
//                               blurRadius: 8,
//                               offset: Offset(0, 4),
//                             )
//                           ],
//                         ),
//                         child: CircleAvatar(
//                           radius: 55,
//                           backgroundColor: Colors.white,
//                           backgroundImage: selectedImage != null
//                               ? FileImage(selectedImage!) as ImageProvider
//                               : (customer!.imageUrl != null &&
//                                       customer!.imageUrl!.isNotEmpty)
//                                   ? NetworkImage(customer!.imageUrl!)
//                                   : const AssetImage('assets/images/user.png')
//                                       as ImageProvider,
//                         ),
//                       ),
//                       // ✅ زر تغيير الصورة (يظهر في وضع التعديل فقط)
//                       if (isEditing)
//                         Positioned(
//                           bottom: 0,
//                           right: 0,
//                           child: GestureDetector(
//                             onTap: _pickImage,
//                             child: Container(
//                               padding: const EdgeInsets.all(8),
//                               decoration: BoxDecoration(
//                                 color: Get.theme.primaryColor,
//                                 shape: BoxShape.circle,
//                                 boxShadow: [
//                                   BoxShadow(
//                                     color: Colors.black26,
//                                     blurRadius: 4,
//                                     offset: Offset(0, 2),
//                                   )
//                                 ],
//                               ),
//                               child: const Icon(
//                                 Icons.camera_alt,
//                                 color: Colors.white,
//                                 size: 20,
//                               ),
//                             ),
//                           ),
//                         ),
//                     ],
//                   ),
//                 ),

//                 const SizedBox(height: 20),

//                 if (!isEditing) ...[
//                   Center(
//                     child: Text(
//                       customer!.name ?? "مستخدم بدون اسم",
//                       style: const TextStyle(
//                         fontSize: 22,
//                         fontWeight: FontWeight.bold,
//                       ),
//                     ),
//                   ),
//                   const SizedBox(height: 16),
//                   _buildInfoCard(
//                     icon: Icons.phone,
//                     label: "رقم الهاتف",
//                     value: customer!.phone,
//                   ),
//                   _buildInfoCard(
//                     icon: Icons.phone_android,
//                     label: "رقم إضافي",
//                     value: customer!.phone2 ?? '-',
//                   ),
//                   _buildInfoCard(
//                     icon: Icons.location_on,
//                     label: "العنوان",
//                     value:
//                         "${customer!.street ?? ''}${customer!.home != null ? '، منزل: ${customer!.home}' : ''}${customer!.flat != null ? '، شقة: ${customer!.flat}' : ''}",
//                   ),
//                   _buildInfoCard(
//                     icon: Icons.note_alt_outlined,
//                     label: "ملاحظات",
//                     value: customer!.note ?? '-',
//                   ),
//                 ] else ...[
//                   _buildTextField(
//                       controller: nameController,
//                       label: "الاسم",
//                       icon: Icons.person),
//                   _buildTextField(
//                       controller: phoneController,
//                       label: "رقم الهاتف",
//                       icon: Icons.phone,
//                       type: TextInputType.phone),
//                   _buildTextField(
//                       controller: phone2Controller,
//                       label: "رقم إضافي",
//                       icon: Icons.phone_android,
//                       type: TextInputType.phone),
//                   _buildTextField(
//                       controller: streetController,
//                       label: "الشارع",
//                       icon: Icons.location_on),
//                   _buildTextField(
//                       controller: homeController,
//                       label: "المنزل",
//                       icon: Icons.home),
//                   _buildTextField(
//                       controller: flatController,
//                       label: "الشقة",
//                       icon: Icons.apartment),
//                   _buildTextField(
//                       controller: noteController,
//                       label: "ملاحظات",
//                       icon: Icons.note_alt_outlined),
//                   const SizedBox(height: 20),

//                   // ✅ زر الحفظ مع loader
//                   OutlinedButton.icon(
//                     onPressed: isLoading ? null : _saveEdits,
//                     icon: isLoading
//                         ? const SizedBox(
//                             width: 20,
//                             height: 20,
//                             child: CircularProgressIndicator(
//                               strokeWidth: 2,
//                               color: Colors.green,
//                             ),
//                           )
//                         : const Icon(Icons.save, color: Colors.green),
//                     label: Text(
//                       isLoading ? "جاري الحفظ..." : "حفظ التعديلات",
//                       style: const TextStyle(
//                           color: Colors.green, fontWeight: FontWeight.bold),
//                     ),
//                     style: OutlinedButton.styleFrom(
//                       side: const BorderSide(color: Colors.green, width: 1.5),
//                       minimumSize: const Size.fromHeight(50),
//                       shape: RoundedRectangleBorder(
//                           borderRadius: BorderRadius.circular(14)),
//                     ),
//                   ),
//                 ],

//                 const SizedBox(height: 30),

//                 // زر تسجيل الخروج
//                 OutlinedButton.icon(
//                   onPressed: _logout,
//                   icon: const Icon(Icons.logout, color: Colors.redAccent),
//                   label: const Text(
//                     "تسجيل الخروج",
//                     style: TextStyle(
//                         color: Colors.redAccent,
//                         fontWeight: FontWeight.bold,
//                         fontSize: 16),
//                   ),
//                   style: OutlinedButton.styleFrom(
//                     side: const BorderSide(color: Colors.redAccent, width: 1.5),
//                     minimumSize: const Size.fromHeight(50),
//                     shape: RoundedRectangleBorder(
//                         borderRadius: BorderRadius.circular(14)),
//                   ),
//                 ),
//               ],
//             ),
//           ),
//         ),
//       ),
//     );
//   }
// }
