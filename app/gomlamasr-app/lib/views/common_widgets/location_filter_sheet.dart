import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/location_filterViewModel.dart';
import 'package:gomlamasr/models/dto/area.dart';
import 'package:gomlamasr/models/dto/city.dart';
import 'package:gomlamasr/models/dto/state.dart';
import 'package:gomlamasr/models/source/local/location_filter_storage.dart';

class LocationFilterSheet {
  static void show({
    required LocationFilterStorage storage,
    required VoidCallback onApplied,
  }) {
    final vm = Get.find<LocationFilterViewModel>();

    if (vm.states.isEmpty) {
      vm.loadStatesIfNeeded();
    }

    vm.loadFromStorage(storage);

    Get.dialog(
      _LocationFilterDialog(
        storage: storage,
        onApplied: onApplied,
        vm: vm,
      ),
      barrierDismissible: true,
    );
  }
}

class _LocationFilterDialog extends StatefulWidget {
  final LocationFilterStorage storage;
  final VoidCallback onApplied;
  final LocationFilterViewModel vm;

  const _LocationFilterDialog({
    required this.storage,
    required this.onApplied,
    required this.vm,
  });

  @override
  State<_LocationFilterDialog> createState() => _LocationFilterDialogState();
}

class _LocationFilterDialogState extends State<_LocationFilterDialog> {
  @override
  Widget build(BuildContext context) {
    return Dialog(
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(20),
      ),
      insetPadding: const EdgeInsets.symmetric(horizontal: 24, vertical: 40),
      child: SingleChildScrollView(
        child: Padding(
          padding: const EdgeInsets.all(20),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // ── Header ──────────────────────────────────────
              Row(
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
                    child: Text(
                      'مسح الفلتر',
                      style: TextStyle(color: Colors.red.shade400),
                    ),
                  ),
                ],
              ),

              const Divider(height: 16),

              // ── Body ────────────────────────────────────────
              Obx(() {
                if (widget.vm.isLoading) {
                  return const Padding(
                    padding: EdgeInsets.symmetric(vertical: 24),
                    child: Center(child: CircularProgressIndicator()),
                  );
                }

                final selectedState = widget.vm.selectedState.value;
                final selectedCity = widget.vm.selectedCity.value;
                final areas = selectedCity?.areas ?? [];

                return Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    // ── المحافظة ──────────────────────────────
                    Text('المحافظة', style: _labelStyle()),
                    const SizedBox(height: 8),
                    _buildStateDropdown(),

                    // ── المدينة ───────────────────────────────
                    if (selectedState != null) ...[
                      const SizedBox(height: 16),
                      Text('المدينة', style: _labelStyle()),
                      const SizedBox(height: 8),
                      _buildCityDropdown(),
                    ],

                    // ── المنطقة ───────────────────────────────
                    if (selectedCity != null && areas.isNotEmpty) ...[
                      const SizedBox(height: 16),
                      Text('المنطقة', style: _labelStyle()),
                      const SizedBox(height: 8),
                      _buildAreaDropdown(areas),
                    ],
                  ],
                );
              }),

              const SizedBox(height: 20),

              // ── زرار تطبيق الفلتر ────────────────────────────
              SizedBox(
                width: double.infinity,
                height: 48,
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
            ],
          ),
        ),
      ),
    );
  }

  TextStyle _labelStyle() => TextStyle(
        fontSize: 16,
        fontWeight: FontWeight.w600,
        color: Colors.grey[600],
      );

  Widget _buildStateDropdown() {
    return DropdownButtonFormField<StateDto>(
      value: widget.vm.selectedState.value,
      decoration: _inputDecoration('اختر المحافظة'),
      menuMaxHeight: 250,
      isExpanded: true,
      items: widget.vm.states
          .map((s) => DropdownMenuItem<StateDto>(
                value: s,
                child: Text(
                  s.nameAr,
                  textDirection: TextDirection.rtl,
                  overflow: TextOverflow.ellipsis,
                ),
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
      menuMaxHeight: 250,
      isExpanded: true,
      items: cities
          .map((c) => DropdownMenuItem<CityDto>(
                value: c,
                child: Text(
                  c.nameAr,
                  textDirection: TextDirection.rtl,
                  overflow: TextOverflow.ellipsis,
                ),
              ))
          .toList(),
      onChanged: (val) {
        if (val != null) setState(() => widget.vm.onCitySelected(val));
      },
    );
  }

  Widget _buildAreaDropdown(List<AreaDto> areas) {
    return DropdownButtonFormField<AreaDto>(
      value: widget.vm.selectedArea.value,
      decoration: _inputDecoration('اختر المنطقة'),
      menuMaxHeight: 250,
      isExpanded: true,
      items: areas
          .map((a) => DropdownMenuItem<AreaDto>(
                value: a,
                child: Text(
                  a.name,
                  textDirection: TextDirection.rtl,
                  overflow: TextOverflow.ellipsis,
                ),
              ))
          .toList(),
      onChanged: (val) {
        if (val != null) setState(() => widget.vm.onAreaSelected(val));
      },
    );
  }

  InputDecoration _inputDecoration(String hint) {
    return InputDecoration(
      hintText: hint,
      hintStyle: TextStyle(color: Colors.grey[400]),
      filled: true,
      fillColor: Colors.grey.shade50,
      isDense: true,
      enabledBorder: OutlineInputBorder(
        borderSide: BorderSide(color: Colors.grey[300]!, width: 1.5),
        borderRadius: BorderRadius.circular(12),
      ),
      focusedBorder: OutlineInputBorder(
        borderSide: BorderSide(color: Get.theme.primaryColor, width: 2),
        borderRadius: BorderRadius.circular(12),
      ),
      contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
    );
  }
}
