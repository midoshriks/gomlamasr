import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/locationViewModel.dart';
import 'package:gomlamasr/domain/orderViewModel.dart';
import 'package:gomlamasr/domain/cartViewModel.dart';
import 'package:gomlamasr/models/dto/customer_dto.dart';
import 'package:gomlamasr/models/dto/order.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/utils/helper.dart';
import 'package:gomlamasr/utils/myStates.dart';
import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
import 'package:collection/collection.dart';

class OrderScreen extends StatefulWidget {
  const OrderScreen({Key? key}) : super(key: key);

  @override
  State<OrderScreen> createState() => _OrderScreenState();
}

class _OrderScreenState extends State<OrderScreen> {
  final _formKey = GlobalKey<FormState>();

  final nameController = TextEditingController();
  final phoneController = TextEditingController();
  final phone2Controller = TextEditingController();
  final streetController = TextEditingController();
  final homeController = TextEditingController();
  final flatController = TextEditingController();
  final noteController = TextEditingController();

  int? selectedStateId;
  int? selectedCityId;

  late final OrderViewModel orderViewModel;
  late final ShoppingCartViewModel cartViewModel;
  late final LocationViewModel locationViewModel;

  CustomerDto? customer;

  double getCartTotal() {
    double total = 0;
    cartViewModel.productCartMap.values.forEach((item) {
      final priceString = cleanPrice(item.price?.toString());
      final price = double.tryParse(priceString ?? '0') ?? 0;
      total += price * item.itemQuantity;
    });
    return total;
  }

  @override
  void initState() {
    super.initState();
    orderViewModel = Get.find<OrderViewModel>();
    cartViewModel = Get.find<ShoppingCartViewModel>();
    orderViewModel.resetState();

    // ✅ تجهيز LocationViewModel بطريقة آمنة
    if (Get.isRegistered<LocationViewModel>()) {
      locationViewModel = Get.find<LocationViewModel>();
    } else {
      locationViewModel = Get.put(LocationViewModel());
    }
    locationViewModel.fetchStates();

    _loadCustomerData();
  }

  void _loadCustomerData() {
    customer = Get.find<CustomerLocalStorage>().getCustomer();
    if (customer != null) {
      nameController.text = customer!.name ?? '';
      phoneController.text = customer!.phone;
      phone2Controller.text = customer!.phone2 ?? '';
      streetController.text = customer!.street ?? '';
      homeController.text = customer!.home ?? '';
      flatController.text = customer!.flat ?? '';
      noteController.text = customer!.note ?? '';
      selectedStateId = customer!.stateId;
      selectedCityId = customer!.cityId;
    }
  }

  @override
  void dispose() {
    nameController.dispose();
    phoneController.dispose();
    phone2Controller.dispose();
    streetController.dispose();
    homeController.dispose();
    flatController.dispose();
    noteController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final productsList = cartViewModel.productCartMap.values.map((item) {
      return {
        'product_id': int.parse(item.id.toString()),
        'quantity': item.itemQuantity,
        'option': item.selectedAttributes?.entries
                .map((entry) => entry.value)
                .toList() ??
            [],
      };
    }).toList();
    print('Products List for Order: $productsList');

    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle(
        statusBarColor: Get.theme.primaryColor,
        statusBarIconBrightness: Brightness.light,
      ),
      child: SafeArea(
        child: Scaffold(
          backgroundColor: Get.theme.colorScheme.onBackground,
          appBar: CustomAppBar(
            title: "request_data".tr,
            backgroundColor: Get.theme.colorScheme.background,
            textColor: Colors.black87,
            centerTitle: true,
            bottomHeight: 0,
            borderRadius: 0,
            showBackButton: false,
            elevation: 4.0,
            shadowColor: const Color(0xFFDBDBDB),
          ),
          body: Obx(() {
            final state = orderViewModel.currentState;

            if (state is LoadingState) {
              return const Center(child: CircularProgressIndicator());
            }

            if (state is FailureState) {
              return Center(
                child: Text(
                  'حدث خطأ أثناء الإرسال: ${state.error}',
                  style: const TextStyle(color: Colors.red),
                ),
              );
            }

            return SingleChildScrollView(
              padding: const EdgeInsets.all(16.0),
              child: Form(
                key: _formKey,
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    ExpansionTile(
                      tilePadding: const EdgeInsets.symmetric(
                          horizontal: 16, vertical: 8),
                      childrenPadding: const EdgeInsets.symmetric(
                          horizontal: 16, vertical: 12),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(20),
                        side: BorderSide(color: Colors.grey.shade300, width: 1),
                      ),
                      collapsedShape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(20),
                        side: BorderSide(color: Colors.grey.shade300, width: 1),
                      ),
                      backgroundColor: Colors.grey.shade50,
                      collapsedBackgroundColor: Colors.white,
                      leading: Icon(Icons.location_on,
                          color: Get.theme.primaryColor),
                      title: const Text(
                        'تفاصيل العنوان',
                        style: TextStyle(
                          fontSize: 20,
                          fontWeight: FontWeight.bold,
                          color: Colors.black,
                        ),
                        textDirection: TextDirection.rtl,
                      ),
                      initiallyExpanded: true,
                      children: [
                        _buildInput('الاسم', nameController),
                        _buildInput('رقم الهاتف', phoneController,
                            keyboard: TextInputType.phone),
                        _buildInput('رقم الهاتف 2', phone2Controller,
                            keyboard: TextInputType.phone),
                        _buildDropdownState('المحافظة'),
                        if (selectedStateId != null)
                          _buildDropdownCity('المدينة'),
                        _buildInput('الشارع', streetController),
                        _buildInput('المنزل', homeController),
                        _buildInput('الشقة', flatController),
                        _buildTextArea('ملاحظات', noteController),
                      ],
                    ),
                    _buildOrderSummary(),
                    _buildDeliveryButton(),
                    const SizedBox(height: 20),
                  ],
                ),
              ),
            );
          }),
        ),
      ),
    );
  }

  Widget _buildDeliveryButton() {
    final productsList = cartViewModel.productCartMap.values.map((item) {
      return {
        'product_id': int.parse(item.id.toString()),
        'quantity': item.itemQuantity,
        'option': item.selectedAttributes?.entries
                .map((entry) => entry.value)
                .toList() ??
            [],
      };
    }).toList();

    return Container(
      width: double.infinity,
      padding: const EdgeInsets.symmetric(vertical: 12, horizontal: 16),
      child: ElevatedButton(
        style: ElevatedButton.styleFrom(
          backgroundColor: Get.theme.primaryColor,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(30),
          ),
          padding: const EdgeInsets.symmetric(vertical: 14),
        ),
        onPressed: productsList.isEmpty
            ? null
            : () async {
                if (!_formKey.currentState!.validate()) return;

                try {
                  // ⬅️ حفظ بيانات العميل المحدثة
                  final currentCustomer =
                      Get.find<CustomerLocalStorage>().getCustomer();

                  final updatedCustomer = CustomerDto(
                    id: currentCustomer?.id ?? 0,
                    token: currentCustomer?.token,
                    email: currentCustomer?.email,
                    imageUrl: currentCustomer?.imageUrl,
                    name: nameController.text,
                    phone: phoneController.text,
                    phone2: phone2Controller.text,
                    stateId: selectedStateId,
                    cityId: selectedCityId,
                    street: streetController.text,
                    home: homeController.text,
                    flat: flatController.text,
                    note: noteController.text,
                  );

                  await Get.find<CustomerLocalStorage>()
                      .saveCustomer(updatedCustomer);
                  print('✅ تم حفظ البيانات: ${updatedCustomer.name}');

                  // ⬅️ إرسال الأوردر
                  final order = OrderRequest(
                    name: nameController.text,
                    phone: phoneController.text,
                    phone2: phone2Controller.text,
                    stateId: selectedStateId ?? 1,
                    cityId: selectedCityId ?? 1,
                    street: streetController.text,
                    home: homeController.text,
                    flat: flatController.text,
                    note: noteController.text,
                    brand: 'Default Brand',
                    products: productsList,
                  );

                  orderViewModel.createOrder(order);
                } catch (e) {
                  print('❌ خطأ في حفظ البيانات: $e');
                  Get.snackbar(
                    'خطأ',
                    'حدث خطأ: $e',
                    backgroundColor: Colors.red.withOpacity(0.2),
                    snackPosition: SnackPosition.BOTTOM,
                  );
                }
              },
        child: const Text(
          'توصيل إلى هذا العنوان',
          style: TextStyle(fontSize: 18, color: Colors.white),
        ),
      ),
    );
  }

  Widget _buildInput(String label, TextEditingController controller,
      {TextInputType keyboard = TextInputType.text, int maxLines = 1}) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: SizedBox(
        height: 65,
        child: TextFormField(
          controller: controller,
          keyboardType: keyboard,
          maxLines: maxLines,
          validator: (value) {
            if (value == null || value.isEmpty) return 'من فضلك أدخل $label';
            return null;
          },
          decoration: InputDecoration(
            labelText: label,
            border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
            contentPadding:
                const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
            filled: true,
            fillColor: Colors.grey.shade50,
          ),
          textDirection: TextDirection.rtl,
        ),
      ),
    );
  }

  Widget _buildTextArea(String label, TextEditingController controller) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 10),
      child: ConstrainedBox(
        constraints: const BoxConstraints(minHeight: 120, maxHeight: 250),
        child: TextFormField(
          controller: controller,
          keyboardType: TextInputType.multiline,
          expands: true,
          maxLines: null,
          textAlignVertical: TextAlignVertical.top,
          decoration: InputDecoration(
            labelText: label,
            alignLabelWithHint: true,
            border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
            focusedBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(14),
              borderSide: const BorderSide(color: Colors.teal, width: 1.8),
            ),
            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(14),
              borderSide: BorderSide(color: Colors.grey, width: 1.2),
            ),
            contentPadding:
                const EdgeInsets.symmetric(horizontal: 16, vertical: 16),
            filled: true,
            fillColor: Colors.white,
            hintText: 'اكتب ملاحظاتك هنا...',
            hintStyle: const TextStyle(fontSize: 16, color: Colors.grey),
          ),
          textDirection: TextDirection.rtl,
          style:
              const TextStyle(fontSize: 18, color: Colors.black87, height: 1.6),
        ),
      ),
    );
  }

  Widget _buildDropdownState(String label) {
    return Obx(() {
      final isLoading = locationViewModel.loading.value;
      final states = locationViewModel.states.toList();

      if (isLoading) return const Center(child: CircularProgressIndicator());
      if (states.isEmpty) {
        return const Center(
          child: Text(
            'لم يتم تحميل المحافظات، تحقق من الاتصال بالإنترنت',
            style: TextStyle(color: Colors.red, fontSize: 16),
          ),
        );
      }

      // ✅ تأكد إن الـ selectedStateId موجود فعلياً في الـ states
      // لو مش موجود، اعمله null عشان الـ dropdown مش يعمل كراش
      final validStateId =
          states.any((s) => s.id == selectedStateId) ? selectedStateId : null;

      return Padding(
        padding: const EdgeInsets.symmetric(vertical: 8),
        child: DropdownButtonFormField<int>(
          value: validStateId,
          decoration: InputDecoration(
            labelText: label,
            border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
            contentPadding:
                const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
            filled: true,
            fillColor: Colors.grey.shade50,
          ),
          items: states
              .map((s) => DropdownMenuItem<int>(
                    value: s.id,
                    child: Text(s.nameAr, textDirection: TextDirection.rtl),
                  ))
              .toList(),
          onChanged: (val) {
            setState(() {
              selectedStateId = val;
              final state = states.firstWhereOrNull((s) => s.id == val);
              final currentCities = state?.cities ?? [];
              selectedCityId =
                  currentCities.isNotEmpty ? currentCities.first.id : null;
            });
          },
        ),
      );
    });
  }

  Widget _buildDropdownCity(String label) {
    // ✅ مش Obx هنا - لأن selectedStateId مش observable
    final state = locationViewModel.states
        .firstWhereOrNull((s) => s.id == selectedStateId);
    final currentCities = state?.cities ?? [];

    if (currentCities.isEmpty) return const SizedBox.shrink();

    // ✅ تأكد إن الـ selectedCityId موجود في الـ currentCities
    final validCityId = currentCities.any((c) => c.id == selectedCityId)
        ? selectedCityId
        : null;

    // ✅ لو الـ city القديمة مش موجودة في الـ state الجديد، صفرها
    if (selectedCityId != null && validCityId == null) {
      WidgetsBinding.instance.addPostFrameCallback((_) {
        if (mounted) {
          setState(() {
            selectedCityId = null;
          });
        }
      });
    }

    // ✅ استخدم firstWhereOrNull بدل firstWhere
    final selectedCity =
        currentCities.firstWhereOrNull((c) => c.id == validCityId);

    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          DropdownButtonFormField<int>(
            value: validCityId,
            decoration: InputDecoration(
              labelText: label,
              border:
                  OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
              contentPadding:
                  const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
              filled: true,
              fillColor: Colors.grey.shade50,
            ),
            items: currentCities
                .map((c) => DropdownMenuItem<int>(
                      value: c.id,
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text(c.nameAr, textDirection: TextDirection.rtl),
                          Text("${c.price}${"currency".tr}",
                              style: const TextStyle(color: Colors.grey)),
                        ],
                      ),
                    ))
                .toList(),
            onChanged: (val) {
              setState(() {
                selectedCityId = val;
              });
            },
          ),
          // ✅ استخدم selectedCity اللي عملناه بـ firstWhereOrNull
          if (selectedCity != null)
            Padding(
              padding: const EdgeInsets.only(top: 8.0),
              child: Text(
                "سعر الشحن: ${selectedCity.price}${"currency".tr}",
                style:
                    const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
              ),
            ),
        ],
      ),
    );
  }

  Widget _buildOrderSummary() {
    return Obx(() {
      double productsTotal = getCartTotal();
      double shipping = 0;

      if (selectedCityId != null) {
        final state = locationViewModel.states
            .firstWhereOrNull((s) => s.id == selectedStateId);
        final city =
            state?.cities.firstWhereOrNull((c) => c.id == selectedCityId);
        shipping = city?.price?.toDouble() ?? 0;
      }

      double finalTotal = productsTotal + shipping;

      return Container(
        margin: const EdgeInsets.symmetric(vertical: 20),
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(18),
          boxShadow: const [
            BoxShadow(
              color: Colors.black12,
              blurRadius: 8,
              offset: Offset(0, 4),
            )
          ],
        ),
        child: Column(
          children: [
            _buildSummaryRow("إجمالي المنتجات", productsTotal, Colors.black87),
            const SizedBox(height: 8),
            _buildSummaryRow("سعر الشحن", shipping, Colors.grey.shade700),
            const Divider(height: 25, thickness: 1),
            _buildSummaryRow("الإجمالي الكلي", finalTotal, Colors.red,
                isBold: true),
          ],
        ),
      );
    });
  }

  Widget _buildSummaryRow(String title, double amount, Color color,
      {bool isBold = false}) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          title,
          style: TextStyle(
            fontSize: 16,
            fontWeight: isBold ? FontWeight.bold : FontWeight.w500,
          ),
        ),
        Text(
          "${amount.toStringAsFixed(2)} جنيه",
          style: TextStyle(
            fontSize: 16,
            color: color,
            fontWeight: isBold ? FontWeight.bold : FontWeight.w500,
          ),
        ),
      ],
    );
  }
}

// ======================= ASSETS CODE ==========================

// import 'package:flutter/material.dart';
// import 'package:flutter/services.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/domain/locationViewModel.dart';
// import 'package:gomlamasr/domain/orderViewModel.dart';
// import 'package:gomlamasr/domain/cartViewModel.dart';
// import 'package:gomlamasr/models/dto/customer_dto.dart';
// import 'package:gomlamasr/models/dto/order.dart';
// import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
// import 'package:gomlamasr/utils/helper.dart';
// import 'package:gomlamasr/utils/myStates.dart';
// import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
// import 'package:collection/collection.dart';

// class OrderScreen extends StatefulWidget {
//   const OrderScreen({Key? key}) : super(key: key);

//   @override
//   State<OrderScreen> createState() => _OrderScreenState();
// }

// class _OrderScreenState extends State<OrderScreen> {
//   final _formKey = GlobalKey<FormState>();

//   final nameController = TextEditingController();
//   final phoneController = TextEditingController();
//   final phone2Controller = TextEditingController();
//   final streetController = TextEditingController();
//   final homeController = TextEditingController();
//   final flatController = TextEditingController();
//   final noteController = TextEditingController();

//   int? selectedStateId;
//   int? selectedCityId;

//   late final OrderViewModel orderViewModel;
//   late final ShoppingCartViewModel cartViewModel;
//   final locationViewModel = Get.put(LocationViewModel());

//   CustomerDto? customer;

//   double getCartTotal() {
//     double total = 0;
//     cartViewModel.productCartMap.values.forEach((item) {
//       final priceString = cleanPrice(item.price?.toString());
//       final price = double.tryParse(priceString ?? '0') ?? 0;
//       total += price * item.itemQuantity;
//     });
//     return total;
//   }

//   @override
//   void initState() {
//     super.initState();
//     orderViewModel = Get.find<OrderViewModel>();
//     cartViewModel = Get.find<ShoppingCartViewModel>();
//     orderViewModel.resetState();
//     locationViewModel.fetchStates();
//     _loadCustomerData();
//   }

//   void _loadCustomerData() {
//     customer = Get.find<CustomerLocalStorage>().getCustomer();
//     if (customer != null) {
//       nameController.text = customer!.name ?? '';
//       phoneController.text = customer!.phone ?? '';
//       phone2Controller.text = customer!.phone2 ?? '';
//       streetController.text = customer!.street ?? '';
//       homeController.text = customer!.home ?? '';
//       flatController.text = customer!.flat ?? '';
//       noteController.text = customer!.note ?? '';
//       selectedStateId = customer!.stateId;
//       selectedCityId = customer!.cityId;
//     }
//   }

//   @override
//   void dispose() {
//     nameController.dispose();
//     phoneController.dispose();
//     phone2Controller.dispose();
//     streetController.dispose();
//     homeController.dispose();
//     flatController.dispose();
//     noteController.dispose();
//     super.dispose();
//   }

//   @override
//   Widget build(BuildContext context) {
//     final productsList = cartViewModel.productCartMap.values.map((item) {
//       return {
//         'product_id': int.parse(item.id.toString()),
//         'quantity': item.itemQuantity,
//         'option': item.selectedAttributes?.entries
//                 .map((entry) => entry.value)
//                 .toList() ??
//             [],
//       };
//     }).toList();
//     print('Products List for Order: $productsList');

//     return AnnotatedRegion<SystemUiOverlayStyle>(
//       value: SystemUiOverlayStyle(
//         statusBarColor: Get.theme.primaryColor,
//         statusBarIconBrightness: Brightness.light,
//       ),
//       child: SafeArea(
//         child: Scaffold(
//           backgroundColor: Get.theme.colorScheme.onBackground,
//           appBar: CustomAppBar(
//             title: "request_data".tr,
//             backgroundColor: Get.theme.colorScheme.background,
//             textColor: Colors.black87,
//             centerTitle: true,
//             bottomHeight: 0,
//             borderRadius: 0,
//             showBackButton: false,
//             elevation: 4.0,
//             shadowColor: const Color(0xFFDBDBDB),
//           ),
//           body: Obx(() {
//             final state = orderViewModel.currentState;

//             if (state is LoadingState) {
//               return const Center(child: CircularProgressIndicator());
//             }

//             if (state is FailureState) {
//               return Center(
//                 child: Text(
//                   'حدث خطأ أثناء الإرسال: ${state.error}',
//                   style: const TextStyle(color: Colors.red),
//                 ),
//               );
//             }

//             return SingleChildScrollView(
//               padding: const EdgeInsets.all(16.0),
//               child: Form(
//                 key: _formKey,
//                 child: Column(
//                   crossAxisAlignment: CrossAxisAlignment.start,
//                   children: [
//                     ExpansionTile(
//                       tilePadding: const EdgeInsets.symmetric(
//                           horizontal: 16, vertical: 8),
//                       childrenPadding: const EdgeInsets.symmetric(
//                           horizontal: 16, vertical: 12),
//                       shape: RoundedRectangleBorder(
//                         borderRadius: BorderRadius.circular(20),
//                         side: BorderSide(color: Colors.grey.shade300, width: 1),
//                       ),
//                       collapsedShape: RoundedRectangleBorder(
//                         borderRadius: BorderRadius.circular(20),
//                         side: BorderSide(color: Colors.grey.shade300, width: 1),
//                       ),
//                       backgroundColor: Colors.grey.shade50,
//                       collapsedBackgroundColor: Colors.white,
//                       leading: Icon(Icons.location_on,
//                           color: Get.theme.primaryColor),
//                       title: Text(
//                         'تفاصيل العنوان',
//                         style: TextStyle(
//                           fontSize: 20,
//                           fontWeight: FontWeight.bold,
//                           color: Colors.black,
//                         ),
//                         textDirection: TextDirection.rtl,
//                       ),
//                       initiallyExpanded: true,
//                       // قسم الحقول القابل للتوسيع
//                       children: [
//                         _buildInput('الاسم', nameController),
//                         _buildInput('رقم الهاتف', phoneController,
//                             keyboard: TextInputType.phone),
//                         _buildInput('رقم الهاتف 2', phone2Controller,
//                             keyboard: TextInputType.phone),
//                         _buildDropdownState('المحافظة'),
//                         if (selectedStateId != null)
//                           _buildDropdownCity('المدينة'),
//                         _buildInput('الشارع', streetController),
//                         _buildInput('المنزل', homeController),
//                         _buildInput('الشقة', flatController),
//                         _buildTextArea('ملاحظات', noteController),
//                       ],
//                     ),

//                     // ملخص الطلب (السعر والشحن)
//                     _buildOrderSummary(),

//                     // زر التوصيل
//                     _buildDeliveryButton(),

//                     const SizedBox(height: 20),
//                   ],
//                 ),
//               ),
//             );
//           }),
//         ),
//       ),
//     );
//   }

//   Widget _buildDeliveryButton() {
//     final productsList = cartViewModel.productCartMap.values.map((item) {
//       return {
//         'product_id': int.parse(item.id.toString()),
//         'quantity': item.itemQuantity,
//         'option': item.selectedAttributes?.entries
//                 .map((entry) => entry.value)
//                 .toList() ??
//             [],
//       };
//     }).toList();

//     return Container(
//       width: double.infinity,
//       padding: const EdgeInsets.symmetric(vertical: 12, horizontal: 16),
//       child: ElevatedButton(
//         style: ElevatedButton.styleFrom(
//           backgroundColor: Get.theme.primaryColor,
//           shape: RoundedRectangleBorder(
//             borderRadius: BorderRadius.circular(30),
//           ),
//           padding: const EdgeInsets.symmetric(vertical: 14),
//         ),
//         onPressed: productsList.isEmpty
//             ? null
//             : () async {
//                 // ⬅️ 1. غيّرها لـ async
//                 if (!_formKey.currentState!.validate()) return;

//                 try {
//                   // ⬅️ 2. حفظ بيانات العميل المحدثة
//                   final currentCustomer =
//                       Get.find<CustomerLocalStorage>().getCustomer();

//                   final updatedCustomer = CustomerDto(
//                     id: currentCustomer?.id ?? 0,
//                     token: currentCustomer?.token,
//                     name: nameController.text,
//                     phone: phoneController.text,
//                     phone2: phone2Controller.text,
//                     stateId: selectedStateId,
//                     cityId: selectedCityId,
//                     street: streetController.text,
//                     home: homeController.text,
//                     flat: flatController.text,
//                     note: noteController.text,
//                     email: currentCustomer?.email, // ✅ جديد
//                     imageUrl: currentCustomer?.imageUrl, // ✅ جديد
//                   );

//                   await Get.find<CustomerLocalStorage>()
//                       .saveCustomer(updatedCustomer);
//                   print('✅ تم حفظ البيانات: ${updatedCustomer.name}');

//                   // ⬅️ 3. إرسال الأوردر (زي ما هو)
//                   final order = OrderRequest(
//                     name: nameController.text,
//                     phone: phoneController.text,
//                     phone2: phone2Controller.text,
//                     stateId: selectedStateId ?? 1,
//                     cityId: selectedCityId ?? 1,
//                     street: streetController.text,
//                     home: homeController.text,
//                     flat: flatController.text,
//                     note: noteController.text,
//                     brand: 'Default Brand',
//                     products: productsList,
//                   );

//                   orderViewModel.createOrder(order);
//                 } catch (e) {
//                   print('❌ خطأ في حفظ البيانات: $e');
//                   Get.snackbar(
//                     'خطأ',
//                     'حدث خطأ: $e',
//                     backgroundColor: Colors.red.withOpacity(0.2),
//                     snackPosition: SnackPosition.BOTTOM,
//                   );
//                 }
//               },
//         child: Text(
//           'توصيل إلى هذا العنوان',
//           style: TextStyle(fontSize: 18, color: Colors.white),
//         ),
//       ),
//     );
//   }

//   Widget _buildInput(String label, TextEditingController controller,
//       {TextInputType keyboard = TextInputType.text, int maxLines = 1}) {
//     return Padding(
//       padding: const EdgeInsets.symmetric(vertical: 8),
//       child: SizedBox(
//         height: 65,
//         child: TextFormField(
//           controller: controller,
//           keyboardType: keyboard,
//           maxLines: maxLines,
//           validator: (value) {
//             if (value == null || value.isEmpty) return 'من فضلك أدخل $label';
//             return null;
//           },
//           decoration: InputDecoration(
//             labelText: label,
//             border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
//             contentPadding:
//                 const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
//             filled: true,
//             fillColor: Colors.grey.shade50,
//           ),
//           textDirection: TextDirection.rtl,
//         ),
//       ),
//     );
//   }

//   Widget _buildTextArea(String label, TextEditingController controller) {
//     return Padding(
//       padding: const EdgeInsets.symmetric(vertical: 10),
//       child: ConstrainedBox(
//         constraints: const BoxConstraints(minHeight: 120, maxHeight: 250),
//         child: TextFormField(
//           controller: controller,
//           keyboardType: TextInputType.multiline,
//           expands: true,
//           maxLines: null,
//           textAlignVertical: TextAlignVertical.top,
//           decoration: InputDecoration(
//             labelText: label,
//             alignLabelWithHint: true,
//             border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
//             focusedBorder: OutlineInputBorder(
//               borderRadius: BorderRadius.circular(14),
//               borderSide: const BorderSide(color: Colors.teal, width: 1.8),
//             ),
//             enabledBorder: OutlineInputBorder(
//               borderRadius: BorderRadius.circular(14),
//               borderSide: BorderSide(color: Colors.grey, width: 1.2),
//             ),
//             contentPadding:
//                 const EdgeInsets.symmetric(horizontal: 16, vertical: 16),
//             filled: true,
//             fillColor: Colors.white,
//             hintText: 'اكتب ملاحظاتك هنا...',
//             hintStyle: const TextStyle(fontSize: 16, color: Colors.grey),
//           ),
//           textDirection: TextDirection.rtl,
//           style:
//               const TextStyle(fontSize: 18, color: Colors.black87, height: 1.6),
//         ),
//       ),
//     );
//   }

//   Widget _buildDropdownState(String label) {
//     return Obx(() {
//       final isLoading = locationViewModel.loading.value;
//       final states = locationViewModel.states;

//       if (isLoading) return const Center(child: CircularProgressIndicator());
//       if (states.isEmpty)
//         return const Center(
//             child: Text('لم يتم تحميل المحافظات، تحقق من الاتصال بالإنترنت',
//                 style: TextStyle(color: Colors.red, fontSize: 16)));

//       return Padding(
//         padding: const EdgeInsets.symmetric(vertical: 8),
//         child: DropdownButtonFormField<int>(
//           value: selectedStateId,
//           decoration: InputDecoration(
//             labelText: label,
//             border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
//             contentPadding:
//                 const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
//             filled: true,
//             fillColor: Colors.grey.shade50,
//           ),
//           items: states
//               .map((s) => DropdownMenuItem<int>(
//                     value: s.id,
//                     child: Text(s.nameAr, textDirection: TextDirection.rtl),
//                   ))
//               .toList(),
//           onChanged: (val) {
//             setState(() {
//               selectedStateId = val;
//               final state = locationViewModel.states
//                   .firstWhereOrNull((s) => s.id == selectedStateId);
//               final currentCities = state?.cities ?? [];
//               selectedCityId =
//                   currentCities.isNotEmpty ? currentCities.first.id : null;
//             });
//           },
//         ),
//       );
//     });
//   }

//   Widget _buildDropdownCity(String label) {
//     final state = locationViewModel.states
//         .firstWhereOrNull((s) => s.id == selectedStateId);
//     final currentCities = state?.cities ?? [];

//     if (selectedCityId != null &&
//         currentCities.every((c) => c.id != selectedCityId)) {
//       WidgetsBinding.instance.addPostFrameCallback((_) {
//         if (mounted)
//           setState(() {
//             selectedCityId = null;
//           });
//       });
//     }

//     return Padding(
//       padding: const EdgeInsets.symmetric(vertical: 8),
//       child: Column(
//         crossAxisAlignment: CrossAxisAlignment.start,
//         children: [
//           DropdownButtonFormField<int>(
//             value: selectedCityId,
//             decoration: InputDecoration(
//               labelText: label,
//               border:
//                   OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
//               contentPadding:
//                   const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
//               filled: true,
//               fillColor: Colors.grey.shade50,
//             ),
//             items: currentCities
//                 .map((c) => DropdownMenuItem<int>(
//                       value: c.id,
//                       child: Row(
//                         mainAxisAlignment: MainAxisAlignment.spaceBetween,
//                         children: [
//                           Text(c.nameAr, textDirection: TextDirection.rtl),
//                           Text("${c.price}" + "currency".tr,
//                               style: const TextStyle(color: Colors.grey)),
//                         ],
//                       ),
//                     ))
//                 .toList(),
//             onChanged: (val) {
//               setState(() {
//                 selectedCityId = val;
//               });
//             },
//           ),
//           if (selectedCityId != null)
//             Padding(
//               padding: const EdgeInsets.only(top: 8.0),
//               child: Text(
//                 "سعر الشحن: ${currentCities.firstWhere((c) => c.id == selectedCityId!).price}" +
//                     "currency".tr,
//                 style:
//                     const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
//               ),
//             ),
//         ],
//       ),
//     );
//   }

//   Widget _buildOrderSummary() {
//     return Obx(() {
//       double productsTotal = getCartTotal();
//       double shipping = 0;

//       if (selectedCityId != null) {
//         final state = locationViewModel.states
//             .firstWhereOrNull((s) => s.id == selectedStateId);
//         final city =
//             state?.cities.firstWhereOrNull((c) => c.id == selectedCityId);
//         shipping = city?.price?.toDouble() ?? 0;
//       }

//       double finalTotal = productsTotal + shipping;

//       return Container(
//         margin: const EdgeInsets.symmetric(vertical: 20),
//         padding: const EdgeInsets.all(16),
//         decoration: BoxDecoration(
//           color: Colors.white,
//           borderRadius: BorderRadius.circular(18),
//           boxShadow: const [
//             BoxShadow(
//               color: Colors.black12,
//               blurRadius: 8,
//               offset: Offset(0, 4),
//             )
//           ],
//         ),
//         child: Column(
//           children: [
//             _buildSummaryRow("إجمالي المنتجات", productsTotal, Colors.black87),
//             const SizedBox(height: 8),
//             _buildSummaryRow("سعر الشحن", shipping, Colors.grey.shade700),
//             const Divider(height: 25, thickness: 1),
//             _buildSummaryRow("الإجمالي الكلي", finalTotal, Colors.red,
//                 isBold: true),
//           ],
//         ),
//       );
//     });
//   }

//   Widget _buildSummaryRow(String title, double amount, Color color,
//       {bool isBold = false}) {
//     return Row(
//       mainAxisAlignment: MainAxisAlignment.spaceBetween,
//       children: [
//         Text(
//           title,
//           style: TextStyle(
//             fontSize: 16,
//             fontWeight: isBold ? FontWeight.bold : FontWeight.w500,
//           ),
//         ),
//         Text(
//           "${amount.toStringAsFixed(2)} جنيه",
//           style: TextStyle(
//             fontSize: 16,
//             color: color,
//             fontWeight: isBold ? FontWeight.bold : FontWeight.w500,
//           ),
//         ),
//       ],
//     );
//   }
// }
