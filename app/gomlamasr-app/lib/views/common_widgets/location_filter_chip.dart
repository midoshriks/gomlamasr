import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/location_filterViewModel.dart';
import 'package:gomlamasr/domain/storeViewModel.dart';
import 'package:gomlamasr/models/dto/store.dart';
import 'package:gomlamasr/models/source/local/location_filter_storage.dart';
import 'package:shared_preferences/shared_preferences.dart';

import 'location_filter_sheet.dart';

class LocationFilterChipRow extends StatefulWidget {
  final VoidCallback onFilterChanged;

  const LocationFilterChipRow({Key? key, required this.onFilterChanged})
      : super(key: key);

  @override
  State<LocationFilterChipRow> createState() => _LocationFilterChipRowState();
}

class _LocationFilterChipRowState extends State<LocationFilterChipRow> {
  LocationFilterStorage? _storage;
  bool _ready = false;
  Worker? _storeWorker;
  bool _isFirstStoreLoad = true; // ✅ تجاهل أول call من ever

  @override
  void initState() {
    super.initState();
    _initStorage();

    // ✅ استمع لتغيير المتجر
    _storeWorker = ever<Store?>(
      Get.find<StoreViewModel>().currentStore,
      (_) {
        // ✅ تجاهل أول مرة عشان مش عايزين نعمل clear عند التسجيل
        if (_isFirstStoreLoad) {
          _isFirstStoreLoad = false;
          return;
        }
        _onStoreChanged();
      },
    );
  }

  @override
  void dispose() {
    _storeWorker?.dispose();
    super.dispose();
  }

  // ✅ لما المتجر يتبدل — امسح الفلتر القديم تلقائي
  void _onStoreChanged() async {
    if (_storage == null) return;
    final vm = Get.find<LocationFilterViewModel>();
    await vm.clearFilter(_storage!);
    widget.onFilterChanged();
  }

  Future<void> _initStorage() async {
    final prefs = await SharedPreferences.getInstance();
    _storage = LocationFilterStorage(prefs);

    final vm = Get.find<LocationFilterViewModel>();
    await vm.loadFromStorage(_storage!);

    if (mounted) setState(() => _ready = true);
  }

  @override
  Widget build(BuildContext context) {
    final storeVM = Get.find<StoreViewModel>();

    return Obx(() {
      final store = storeVM.currentStore.value;
      final areasActive = store?.areasActive ?? false;

      // ✅ لو areasActive == false → اخفي فوراً
      if (!areasActive) return const SizedBox.shrink();

      // ✅ لو storage لسه مش جاهز
      if (!_ready || _storage == null) return const SizedBox.shrink();

      final vm = Get.find<LocationFilterViewModel>();

      return Padding(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
        child: Row(
          children: [
            // ── Chip الفلتر ────────────────────────────────
            Obx(() {
              final hasFilter = vm.hasFilter.value;
              final label = vm.filterLabel.value;

              return Expanded(
                // ✅ خلّيه ياخد كل العرض
                child: GestureDetector(
                  onTap: () => _openSheet(context),
                  child: AnimatedContainer(
                    duration: const Duration(milliseconds: 200),
                    width: double.infinity, // ✅ عرض كامل
                    padding: const EdgeInsets.symmetric(
                        horizontal: 16, vertical: 12),
                    decoration: BoxDecoration(
                      color: hasFilter
                          ? Get.theme.primaryColor
                          : Get.theme.colorScheme.background,
                      borderRadius: BorderRadius.circular(24),
                      border: Border.all(
                        color: hasFilter
                            ? Get.theme.primaryColor
                            : Colors.grey.shade300,
                      ),
                    ),
                    child: Row(
                      mainAxisSize: MainAxisSize.max,
                      children: [
                        Icon(
                          Icons.location_on,
                          size: 20,
                          color: hasFilter ? Colors.white : Colors.grey[600],
                        ),
                        const SizedBox(width: 8),
                        Expanded(
                          // ✅ النص يمتد
                          child: Text(
                            hasFilter ? label : 'كل المناطق',
                            style: TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.w500,
                              color:
                                  hasFilter ? Colors.white : Colors.grey[700],
                            ),
                          ),
                        ),
                        Icon(
                          Icons.arrow_drop_down,
                          size: 22,
                          color: hasFilter ? Colors.white : Colors.grey[600],
                        ),
                      ],
                    ),
                  ),
                ),
              );
            }),

            // ── زرار X لمسح الفلتر ──────────────────────────
            Obx(() {
              if (!vm.hasFilter.value) return const SizedBox.shrink();
              return GestureDetector(
                onTap: () async {
                  await vm.clearFilter(_storage!);
                  widget.onFilterChanged();
                },
                child: Container(
                  margin: const EdgeInsets.only(right: 8),
                  padding: const EdgeInsets.all(6),
                  decoration: BoxDecoration(
                    color: Colors.red.shade50,
                    shape: BoxShape.circle,
                    border: Border.all(color: Colors.red.shade200),
                  ),
                  child: Icon(
                    Icons.close,
                    size: 16,
                    color: Colors.red.shade400,
                  ),
                ),
              );
            }),
          ],
        ),
      );

      // Small Btn

      // return Padding(
      //   padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
      //   child: Row(
      //     children: [
      //       // ── Chip الفلتر ────────────────────────────────
      //       Obx(() {
      //         final hasFilter = vm.hasFilter.value;
      //         final label = vm.filterLabel.value;

      //         return GestureDetector(
      //           onTap: () => _openSheet(context),
      //           child: AnimatedContainer(
      //             duration: const Duration(milliseconds: 200),
      //             padding:
      //                 const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
      //             decoration: BoxDecoration(
      //               color: hasFilter
      //                   ? Get.theme.primaryColor
      //                   : Get.theme.colorScheme.background,
      //               borderRadius: BorderRadius.circular(24),
      //               border: Border.all(
      //                 color: hasFilter
      //                     ? Get.theme.primaryColor
      //                     : Colors.grey.shade300,
      //               ),
      //             ),
      //             child: Row(
      //               mainAxisSize: MainAxisSize.min,
      //               children: [
      //                 Icon(
      //                   Icons.location_on,
      //                   size: 16,
      //                   color: hasFilter ? Colors.white : Colors.grey[600],
      //                 ),
      //                 const SizedBox(width: 6),
      //                 Text(
      //                   hasFilter ? label : 'كل المناطق',
      //                   style: TextStyle(
      //                     fontSize: 16,
      //                     fontWeight: FontWeight.w500,
      //                     color: hasFilter ? Colors.white : Colors.grey[700],
      //                   ),
      //                 ),
      //                 const SizedBox(width: 4),
      //                 Icon(
      //                   Icons.arrow_drop_down,
      //                   size: 18,
      //                   color: hasFilter ? Colors.white : Colors.grey[600],
      //                 ),
      //               ],
      //             ),
      //           ),
      //         );
      //       }),

      //       // ── زرار X لمسح الفلتر ──────────────────────────
      //       Obx(() {
      //         if (!vm.hasFilter.value) return const SizedBox.shrink();
      //         return GestureDetector(
      //           onTap: () async {
      //             await vm.clearFilter(_storage!);
      //             widget.onFilterChanged();
      //           },
      //           child: Container(
      //             margin: const EdgeInsets.only(right: 8),
      //             padding: const EdgeInsets.all(4),
      //             decoration: BoxDecoration(
      //               color: Colors.red.shade50,
      //               shape: BoxShape.circle,
      //               border: Border.all(color: Colors.red.shade200),
      //             ),
      //             child: Icon(
      //               Icons.close,
      //               size: 14,
      //               color: Colors.red.shade400,
      //             ),
      //           ),
      //         );
      //       }),
      //     ],
      //   ),
      // );
    });
  }

  void _openSheet(BuildContext context) {
    if (_storage == null) return;
    LocationFilterSheet.show(
      storage: _storage!,
      onApplied: widget.onFilterChanged,
    );
  }
}
