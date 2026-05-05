import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/location_filterViewModel.dart';
import 'package:gomlamasr/models/dto/city.dart';
import 'package:gomlamasr/models/dto/state.dart';
import 'package:gomlamasr/models/source/local/location_filter_storage.dart';

class LocationFilterSheet {
  /// افتح الـ sheet بنفس أسلوب المشروع
  static void show({
    required LocationFilterStorage storage,
    required VoidCallback onApplied,
  }) {
    final vm = Get.find<LocationFilterViewModel>();

    // جيب المحافظات لو مش موجودة
    if (vm.states.isEmpty) {
      vm.loadStatesIfNeeded();
    }

    // حمّل الفلتر المحفوظ
    vm.loadFromStorage(storage);

    Get.bottomSheet(
      _LocationFilterContent(
        storage: storage,
        onApplied: onApplied,
        vm: vm,
      ),
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      ignoreSafeArea: false,
    );
  }
}

// ── الـ Content Widget ────────────────────────────────────────────────────────
class _LocationFilterContent extends StatefulWidget {
  final LocationFilterStorage storage;
  final VoidCallback onApplied;
  final LocationFilterViewModel vm;

  const _LocationFilterContent({
    required this.storage,
    required this.onApplied,
    required this.vm,
  });

  @override
  State<_LocationFilterContent> createState() => _LocationFilterContentState();
}

class _LocationFilterContentState extends State<_LocationFilterContent> {
  @override
  Widget build(BuildContext context) {
    return Container(
      padding: EdgeInsets.only(
        bottom: MediaQuery.of(context).viewInsets.bottom,
      ),
      decoration: const BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          // ── Handle ────────────────────────────────────────
          Container(
            width: 40,
            height: 4,
            margin: const EdgeInsets.only(top: 12, bottom: 16),
            decoration: BoxDecoration(
              color: Colors.grey[300],
              borderRadius: BorderRadius.circular(10),
            ),
          ),

          // ── Header ────────────────────────────────────────
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 20),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text(
                  'فلتر حسب الموقع',
                  style: TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                TextButton(
                  onPressed: () async {
                    await widget.vm.clearFilter(widget.storage);
                    widget.onApplied();
                    Get.back();
                  },
                  child: const Text(
                    'مسح الفلتر',
                    style: TextStyle(color: Colors.red),
                  ),
                ),
              ],
            ),
          ),

          const Divider(height: 1),
          const SizedBox(height: 16),

          // ── Body ──────────────────────────────────────────
          Obx(() {
            if (widget.vm.isLoading) {
              return const Padding(
                padding: EdgeInsets.all(32),
                child: Center(child: CircularProgressIndicator()),
              );
            }

            return Padding(
              padding: const EdgeInsets.symmetric(horizontal: 20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // ── المحافظة ────────────────────────────
                  const Text(
                    'المحافظة',
                    style: TextStyle(
                      fontSize: 14,
                      fontWeight: FontWeight.w600,
                      color: Colors.black54,
                    ),
                  ),
                  const SizedBox(height: 8),
                  _buildStateDropdown(),

                  // ── المدينة ─────────────────────────────
                  if (widget.vm.selectedState.value != null) ...[
                    const SizedBox(height: 16),
                    const Text(
                      'المدينة',
                      style: TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.w600,
                        color: Colors.black54,
                      ),
                    ),
                    const SizedBox(height: 8),
                    _buildCityDropdown(),
                  ],
                ],
              ),
            );
          }),

          const SizedBox(height: 20),

          // ── زرار تطبيق الفلتر ─────────────────────────────
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 20),
            child: SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton(
                onPressed: () async {
                  if (widget.vm.selectedState.value == null) {
                    Get.snackbar(
                      'تنبيه',
                      'اختر محافظة على الأقل',
                      snackPosition: SnackPosition.BOTTOM,
                    );
                    return;
                  }
                  await widget.vm.applyFilter(widget.storage);
                  widget.onApplied();
                  Get.back();
                },
                style: ElevatedButton.styleFrom(
                  backgroundColor: Get.theme.primaryColor,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                  elevation: 0,
                ),
                child: const Text(
                  'تطبيق الفلتر',
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 16,
                    fontWeight: FontWeight.w600,
                  ),
                ),
              ),
            ),
          ),

          const SizedBox(height: 24),
        ],
      ),
    );
  }

  Widget _buildStateDropdown() {
    return DropdownButtonFormField<StateDto>(
      value: widget.vm.selectedState.value,
      decoration: _inputDecoration('اختر المحافظة'),
      isExpanded: true,
      items: widget.vm.states
          .map((s) => DropdownMenuItem<StateDto>(
                value: s,
                child: Text(s.nameAr, textDirection: TextDirection.rtl),
              ))
          .toList(),
      onChanged: (val) {
        if (val != null) setState(() => widget.vm.onStateSelected(val));
      },
    );
  }

  Widget _buildCityDropdown() {
    final cities = widget.vm.selectedState.value?.cities ?? [];

    return DropdownButtonFormField<CityDto>(
      value: widget.vm.selectedCity.value,
      decoration: _inputDecoration('اختر المدينة'),
      isExpanded: true,
      items: cities
          .map((c) => DropdownMenuItem<CityDto>(
                value: c,
                child: Text(c.nameAr, textDirection: TextDirection.rtl),
              ))
          .toList(),
      onChanged: (val) {
        if (val != null) setState(() => widget.vm.onCitySelected(val));
      },
    );
  }

  InputDecoration _inputDecoration(String hint) {
    return InputDecoration(
      hintText: hint,
      hintStyle: TextStyle(color: Colors.grey[400]),
      filled: true,
      fillColor: Colors.white,
      enabledBorder: OutlineInputBorder(
        borderSide: BorderSide(color: Colors.grey[300]!, width: 1.5),
        borderRadius: BorderRadius.circular(12),
      ),
      focusedBorder: OutlineInputBorder(
        borderSide: BorderSide(color: Get.theme.primaryColor, width: 2),
        borderRadius: BorderRadius.circular(12),
      ),
      contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
    );
  }
}

// ==================================================================
// import 'package:flutter/material.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/domain/location_filterViewModel.dart';
// import 'package:gomlamasr/models/dto/city.dart';
// import 'package:gomlamasr/models/dto/state.dart';
// import 'package:gomlamasr/models/source/local/location_filter_storage.dart';

// class LocationFilterSheet {
//   static void show({
//     required LocationFilterStorage storage,
//     required VoidCallback onApplied,
//   }) {
//     final vm = Get.find<LocationFilterViewModel>();

//     if (vm.states.isEmpty) {
//       vm.loadStatesIfNeeded();
//     }

//     vm.loadFromStorage(storage);

//     // ✅ شاشة كاملة بدل Bottom Sheet
//     Get.to(
//       () => Scaffold(
//         appBar: AppBar(
//           title: const Text('فلتر حسب الموقع'),
//           backgroundColor: Get.theme.primaryColor,
//           foregroundColor: Colors.white,
//           elevation: 0,
//           actions: [
//             TextButton(
//               onPressed: () async {
//                 await vm.clearFilter(storage);
//                 onApplied();
//                 Get.back();
//               },
//               child: const Text(
//                 'مسح',
//                 style: TextStyle(color: Colors.white, fontSize: 16),
//               ),
//             ),
//           ],
//         ),
//         body: _LocationFilterContent(
//           storage: storage,
//           onApplied: onApplied,
//           vm: vm,
//         ),
//       ),
//       transition: Transition.rightToLeft,
//     );
//   }
// }

// // ── الـ Content Widget ────────────────────────────────────────────────────────
// class _LocationFilterContent extends StatefulWidget {
//   final LocationFilterStorage storage;
//   final VoidCallback onApplied;
//   final LocationFilterViewModel vm;

//   const _LocationFilterContent({
//     required this.storage,
//     required this.onApplied,
//     required this.vm,
//   });

//   @override
//   State<_LocationFilterContent> createState() => _LocationFilterContentState();
// }

// class _LocationFilterContentState extends State<_LocationFilterContent> {
//   @override
//   Widget build(BuildContext context) {
//     return Container(
//       color: Colors.white,
//       child: Column(
//         mainAxisSize: MainAxisSize.min,
//         children: [
//           // ── Body ──────────────────────────────────────────
//           Obx(() {
//             if (widget.vm.isLoading) {
//               return const Padding(
//                 padding: EdgeInsets.all(32),
//                 child: Center(child: CircularProgressIndicator()),
//               );
//             }

//             return Padding(
//               padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 24),
//               child: Column(
//                 crossAxisAlignment: CrossAxisAlignment.start,
//                 children: [
//                   // ── المحافظة ────────────────────────────
//                   const Text(
//                     'المحافظة',
//                     style: TextStyle(
//                       fontSize: 14,
//                       fontWeight: FontWeight.w600,
//                       color: Colors.black54,
//                     ),
//                   ),
//                   const SizedBox(height: 8),
//                   _buildStateDropdown(),

//                   // ── المدينة ─────────────────────────────
//                   if (widget.vm.selectedState.value != null) ...[
//                     const SizedBox(height: 16),
//                     const Text(
//                       'المدينة',
//                       style: TextStyle(
//                         fontSize: 14,
//                         fontWeight: FontWeight.w600,
//                         color: Colors.black54,
//                       ),
//                     ),
//                     const SizedBox(height: 8),
//                     _buildCityDropdown(),
//                   ],
//                 ],
//               ),
//             );
//           }),

//           const SizedBox(height: 20),

//           // ── زرار تطبيق الفلتر ─────────────────────────────
//           Padding(
//             padding: const EdgeInsets.symmetric(horizontal: 20),
//             child: SizedBox(
//               width: double.infinity,
//               height: 50,
//               child: ElevatedButton(
//                 onPressed: () async {
//                   if (widget.vm.selectedState.value == null) {
//                     Get.snackbar(
//                       'تنبيه',
//                       'اختر محافظة على الأقل',
//                       snackPosition: SnackPosition.BOTTOM,
//                     );
//                     return;
//                   }
//                   await widget.vm.applyFilter(widget.storage);
//                   widget.onApplied();
//                   Get.back();
//                 },
//                 style: ElevatedButton.styleFrom(
//                   backgroundColor: Get.theme.primaryColor,
//                   shape: RoundedRectangleBorder(
//                     borderRadius: BorderRadius.circular(12),
//                   ),
//                   elevation: 0,
//                 ),
//                 child: const Text(
//                   'تطبيق الفلتر',
//                   style: TextStyle(
//                     color: Colors.white,
//                     fontSize: 16,
//                     fontWeight: FontWeight.w600,
//                   ),
//                 ),
//               ),
//             ),
//           ),

//           const SizedBox(height: 24),
//         ],
//       ),
//     );
//   }

//   Widget _buildStateDropdown() {
//     return DropdownButtonFormField<StateDto>(
//       value: widget.vm.selectedState.value,
//       decoration: _inputDecoration('اختر المحافظة'),
//       isExpanded: true,
//       items: widget.vm.states
//           .map((s) => DropdownMenuItem<StateDto>(
//                 value: s,
//                 child: Text(s.nameAr, textDirection: TextDirection.rtl),
//               ))
//           .toList(),
//       onChanged: (val) {
//         if (val != null) setState(() => widget.vm.onStateSelected(val));
//       },
//     );
//   }

//   Widget _buildCityDropdown() {
//     final cities = widget.vm.selectedState.value?.cities ?? [];

//     return DropdownButtonFormField<CityDto>(
//       value: widget.vm.selectedCity.value,
//       decoration: _inputDecoration('اختر المدينة'),
//       isExpanded: true,
//       items: cities
//           .map((c) => DropdownMenuItem<CityDto>(
//                 value: c,
//                 child: Text(c.nameAr, textDirection: TextDirection.rtl),
//               ))
//           .toList(),
//       onChanged: (val) {
//         if (val != null) setState(() => widget.vm.onCitySelected(val));
//       },
//     );
//   }

//   InputDecoration _inputDecoration(String hint) {
//     return InputDecoration(
//       hintText: hint,
//       hintStyle: TextStyle(color: Colors.grey[400]),
//       filled: true,
//       fillColor: Colors.white,
//       enabledBorder: OutlineInputBorder(
//         borderSide: BorderSide(color: Colors.grey[300]!, width: 1.5),
//         borderRadius: BorderRadius.circular(12),
//       ),
//       focusedBorder: OutlineInputBorder(
//         borderSide: BorderSide(color: Get.theme.primaryColor, width: 2),
//         borderRadius: BorderRadius.circular(12),
//       ),
//       contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
//     );
//   }
// }
