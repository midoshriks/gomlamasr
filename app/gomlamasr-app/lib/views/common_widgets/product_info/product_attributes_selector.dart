import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/models/dto/product.dart';

class ProductAttributesSelector extends StatefulWidget {
  final List<ProductAttribute>? attributes;
  final Map<int?, int?>?
      initialSelection; // ✅ إضافة parameter للاختيارات المسبقة
  final Function(Map<int?, int?>)? onSelectionChanged;

  const ProductAttributesSelector({
    Key? key,
    this.attributes,
    this.initialSelection,
    this.onSelectionChanged,
  }) : super(key: key);

  @override
  _ProductAttributesSelectorState createState() =>
      _ProductAttributesSelectorState();
}

class _ProductAttributesSelectorState extends State<ProductAttributesSelector> {
  /// 🔹 نخزن الاختيارات هنا
  late Map<int?, int?> selectedOptions;

  @override
  void initState() {
    super.initState();

    // ✅ نبدأ بالاختيارات المرسلة مسبقًا إذا موجودة
    selectedOptions = Map<int?, int?>.from(widget.initialSelection ?? {});

    // ✅ لو مفيش اختيارات، نختار أول option لكل attribute
    widget.attributes?.forEach((attr) {
      if (!selectedOptions.containsKey(attr.id) &&
          attr.options != null &&
          attr.options!.isNotEmpty) {
        selectedOptions[attr.id] = attr.options!.first.id;
      }
    });
  }

  void _onOptionSelected(int? attrId, int? optionId) {
    setState(() {
      selectedOptions[attrId] = optionId;
    });

    /// 🔥 نبعث نسخة مش reference
    if (widget.onSelectionChanged != null) {
      widget.onSelectionChanged!(
        Map<int?, int?>.from(selectedOptions),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    if (widget.attributes == null || widget.attributes!.isEmpty) {
      return const SizedBox.shrink();
    }

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: widget.attributes!.asMap().entries.map((entry) {
        final int index = entry.key;
        final ProductAttribute attribute = entry.value;

        return Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            /// 🔹 اسم الخاصية
            Padding(
              padding: const EdgeInsets.symmetric(vertical: 8),
              child: Text(
                attribute.name ?? '',
                style: const TextStyle(
                  fontSize: 18,
                  fontWeight: FontWeight.bold,
                  color: Colors.black87,
                ),
              ),
            ),

            /// 🔹 الخيارات
            SizedBox(
              height: 45,
              child: ListView.separated(
                scrollDirection: Axis.horizontal,
                physics: const BouncingScrollPhysics(),
                itemCount: attribute.options?.length ?? 0,
                separatorBuilder: (_, __) => const SizedBox(width: 12),
                itemBuilder: (context, i) {
                  final option = attribute.options![i];
                  final bool isSelected =
                      selectedOptions[attribute.id] == option.id;

                  return GestureDetector(
                    onTap: () => _onOptionSelected(attribute.id, option.id),
                    child: Container(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 20,
                        vertical: 10,
                      ),
                      decoration: BoxDecoration(
                        color: isSelected
                            ? Colors.deepPurple.shade50
                            : Colors.white,
                        border: Border.all(
                          color: isSelected
                              ? Get.theme.primaryColor
                              : Colors.grey.shade400,
                          width: isSelected ? 2 : 1,
                        ),
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Text(
                        option.name ?? '',
                        style: TextStyle(
                          fontSize: 16,
                          fontWeight:
                              isSelected ? FontWeight.bold : FontWeight.normal,
                        ),
                      ),
                    ),
                  );
                },
              ),
            ),

            /// 🔹 فاصل
            if (index != widget.attributes!.length - 1)
              Padding(
                padding: const EdgeInsets.only(top: 20),
                child: Divider(color: Colors.grey.shade300),
              ),
          ],
        );
      }).toList(),
    );
  }
}

// ================================= Assets File ==============================

// import 'package:flutter/material.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/models/dto/product.dart';

// class ProductAttributesSelector extends StatefulWidget {
//   final List<ProductAttribute>? attributes;
//   final Function(Map<int?, int?>)? onSelectionChanged;

//   const ProductAttributesSelector({
//     Key? key,
//     this.attributes,
//     this.onSelectionChanged,
//   }) : super(key: key);

//   @override
//   _ProductAttributesSelectorState createState() =>
//       _ProductAttributesSelectorState();
// }

// class _ProductAttributesSelectorState extends State<ProductAttributesSelector> {
//   /// 🔹 نخزن الاختيارات هنا
//   final Map<int?, int?> selectedOptions = {};

//   void _onOptionSelected(int? attrId, int? optionId) {
//     setState(() {
//       selectedOptions[attrId] = optionId;
//     });

//     /// 🔥 مهم جدًا: نبعث نسخة مش reference
//     if (widget.onSelectionChanged != null) {
//       widget.onSelectionChanged!(
//         Map<int?, int?>.from(selectedOptions),
//       );
//     }
//   }

//   @override
//   Widget build(BuildContext context) {
//     if (widget.attributes == null || widget.attributes!.isEmpty) {
//       return const SizedBox.shrink();
//     }

//     return Column(
//       crossAxisAlignment: CrossAxisAlignment.start,
//       children: widget.attributes!.asMap().entries.map((entry) {
//         final int index = entry.key;
//         final ProductAttribute attribute = entry.value;

//         return Column(
//           crossAxisAlignment: CrossAxisAlignment.start,
//           children: [
//             /// 🔹 اسم الخاصية
//             Padding(
//               padding: const EdgeInsets.symmetric(vertical: 8),
//               child: Text(
//                 attribute.name ?? '',
//                 style: const TextStyle(
//                   fontSize: 18,
//                   fontWeight: FontWeight.bold,
//                   color: Colors.black87,
//                 ),
//               ),
//             ),

//             /// 🔹 الخيارات
//             SizedBox(
//               height: 45,
//               child: ListView.separated(
//                 scrollDirection: Axis.horizontal,
//                 physics: const BouncingScrollPhysics(),
//                 itemCount: attribute.options?.length ?? 0,
//                 separatorBuilder: (_, __) => const SizedBox(width: 12),
//                 itemBuilder: (context, i) {
//                   final option = attribute.options![i];
//                   final bool isSelected =
//                       selectedOptions[attribute.id] == option.id;

//                   return GestureDetector(
//                     onTap: () => _onOptionSelected(attribute.id, option.id),
//                     child: Container(
//                       padding: const EdgeInsets.symmetric(
//                         horizontal: 20,
//                         vertical: 10,
//                       ),
//                       decoration: BoxDecoration(
//                         color: isSelected
//                             ? Colors.deepPurple.shade50
//                             : Colors.white,
//                         border: Border.all(
//                           color: isSelected
//                               ? Get.theme.primaryColor
//                               : Colors.grey.shade400,
//                           width: isSelected ? 2 : 1,
//                         ),
//                         borderRadius: BorderRadius.circular(12),
//                       ),
//                       child: Text(
//                         option.name ?? '',
//                         style: TextStyle(
//                           fontSize: 16,
//                           fontWeight:
//                               isSelected ? FontWeight.bold : FontWeight.normal,
//                         ),
//                       ),
//                     ),
//                   );
//                 },
//               ),
//             ),

//             /// 🔹 فاصل
//             if (index != widget.attributes!.length - 1)
//               Padding(
//                 padding: const EdgeInsets.only(top: 20),
//                 child: Divider(color: Colors.grey.shade300),
//               ),
//           ],
//         );
//       }).toList(),
//     );
//   }
// }
