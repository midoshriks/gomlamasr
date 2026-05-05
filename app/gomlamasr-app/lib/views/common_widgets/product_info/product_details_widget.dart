import 'package:flutter/material.dart';
import 'package:get/get.dart';

// الكومبوننت لعرض تفاصيل المنتج
class ProductDetailsWidget extends StatelessWidget {
  final String offerName;
  final String price;
  final String regularPrice;
  final String discount;
  final String productName;
  final int offerLimit;
  final String quantity;
  final String categories;
  final String storehouse;
  final String shopName;

  // Constructor لتحديد كافة المدخلات التي سيحتاجها الكومبوننت
  const ProductDetailsWidget({
    Key? key,
    required this.offerName,
    required this.price,
    required this.regularPrice,
    required this.discount,
    required this.productName,
    required this.offerLimit,
    required this.quantity,
    required this.categories,
    required this.storehouse,
    required this.shopName,
  }) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return SingleChildScrollView(
      child: Padding(
        padding: const EdgeInsets.all(0),
        child: Container(
          padding: const EdgeInsets.all(16),
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: BorderRadius.circular(12),
            boxShadow: [
              BoxShadow(
                color: Colors.grey.withOpacity(0.3),
                spreadRadius: 1,
                blurRadius: 5,
                offset: Offset(0, 3),
              ),
            ],
          ),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  // Offer Label
                  if (offerName.isNotEmpty && offerName != "0") ...[
                    Container(
                      padding: const EdgeInsets.symmetric(
                          horizontal: 8, vertical: 4),
                      decoration: BoxDecoration(
                        color: Colors.red,
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: Text(
                        offerName,
                        style: const TextStyle(
                          color: Colors.white,
                          fontSize: 14,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                    ),
                    const SizedBox(width: 10),
                  ],

                  // Storehouse / Shop name
                  Flexible(
                    fit: FlexFit.loose,
                    child: Container(
                      padding: const EdgeInsets.symmetric(
                          horizontal: 8, vertical: 4),
                      decoration: BoxDecoration(
                        color: Colors.yellow,
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: Text(
                        storehouse == "main"
                            ? 'يباع من ' + 'app_name'.tr + ' (' + shopName + ')'
                            : 'يباع من تاجر ' + shopName,
                        style: const TextStyle(
                          color: Colors.black,
                          fontSize: 14,
                          fontWeight: FontWeight.bold,
                        ),
                        overflow: TextOverflow.ellipsis,
                      ),
                    ),
                  ),
                ],
              ),
              // ================= Row Two ================
              // Row(
              //   children: [
              //     // Offer Label
              //     if (offerName.isNotEmpty && offerName != "0") ...[
              //       Container(
              //         padding: const EdgeInsets.symmetric(
              //             horizontal: 8, vertical: 4),
              //         decoration: BoxDecoration(
              //           color: Colors.red,
              //           borderRadius: BorderRadius.circular(8),
              //         ),
              //         child: Text(
              //           offerName,
              //           style: const TextStyle(
              //             color: Colors.white,
              //             fontSize: 14,
              //             fontWeight: FontWeight.bold,
              //           ),
              //         ),
              //       ),
              //       const SizedBox(width: 10),
              //     ],

              //     // Storehouse / Shop name
              //     Expanded(
              //       // <- هنا الحل لمنع overflow
              //       child: Container(
              //         padding: const EdgeInsets.symmetric(
              //             horizontal: 8, vertical: 4),
              //         decoration: BoxDecoration(
              //           color: Colors.yellow,
              //           borderRadius: BorderRadius.circular(8),
              //         ),
              //         child: Text(
              //           storehouse == "main"
              //               ? 'يباع من ' + 'app_name'.tr + ' (' + shopName + ')'
              //               : 'يباع من تاجر ' + shopName,
              //           style: const TextStyle(
              //             color: Colors.black,
              //             fontSize: 14,
              //             fontWeight: FontWeight.bold,
              //           ),
              //           overflow:
              //               TextOverflow.ellipsis, // <- اختصار النص الطويل
              //         ),
              //       ),
              //     ),
              //   ],
              // ),
              // =================  Row One =======================
              // Row(
              //   children: [
              //     // Offer Label
              //     if (offerName.isNotEmpty && offerName != "0") ...[
              //       Container(
              //         padding: EdgeInsets.symmetric(horizontal: 8, vertical: 4),
              //         decoration: BoxDecoration(
              //           color: Colors.red,
              //           borderRadius: BorderRadius.circular(8),
              //         ),
              //         child: Text(
              //           offerName,
              //           style: TextStyle(
              //             color: Colors.white,
              //             fontSize: 14,
              //             fontWeight: FontWeight.bold,
              //           ),
              //         ),
              //       ),
              //     ],
              //     const SizedBox(width: 10),
              //     Container(
              //       padding: EdgeInsets.symmetric(horizontal: 8, vertical: 4),
              //       decoration: BoxDecoration(
              //         color: Colors.yellow,
              //         borderRadius: BorderRadius.circular(8),
              //       ),
              //       child: Text(
              //         storehouse == "main"
              //             ? 'يباع من ' + 'app_name'.tr + ' (' + shopName + ')'
              //             : 'يباع من ' + 'تاجر' + shopName,
              //         // '(' + shopName + ')',
              //         // storehouse.tr + '(' + shopName + ')',
              //         style: TextStyle(
              //           color: Colors.black,
              //           fontSize: 14,
              //           fontWeight: FontWeight.bold,
              //         ),
              //       ),
              //     ),
              //   ],
              // ),

              SizedBox(height: 6),

              // Price Section
              Row(
                children: [
                  if (discount != null &&
                      discount.isNotEmpty &&
                      !discount.startsWith("0")) ...[
                    Text(
                      "-",
                      style: TextStyle(
                          fontSize: 16,
                          color: Colors.red,
                          fontWeight: FontWeight.bold),
                    ),
                    Text(
                      discount.split('.')[0],
                      style: TextStyle(
                          fontSize: 16,
                          color: Colors.red,
                          fontWeight: FontWeight.bold),
                    ),
                  ],
                  SizedBox(width: 10),
                  Transform.translate(
                    offset:
                        Offset(0, 8), // نزلها لتحت 3px (غيّر الرقم حسب ما تحب)
                    child: Text(
                      // '00',
                      '${price.split('.')[1]} .',
                      style: TextStyle(
                        fontSize: 14,
                        color: Colors.black,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ),
                  SizedBox(width: 1),
                  Text(
                    // price,
                    price.split('.')[0],
                    style: TextStyle(
                      fontSize: 20,
                      color: Colors.black,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  SizedBox(width: 2),
                  Transform.translate(
                    offset:
                        Offset(0, 8), // نزلها لتحت 3px (غيّر الرقم حسب ما تحب)
                    child: Text(
                      'currency'.tr,
                      style: TextStyle(
                        fontSize: 14,
                        color: Colors.black,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ),
                ],
              ),
              // SizedBox(height: 10),
              if (discount != null &&
                  discount.isNotEmpty &&
                  !discount.startsWith("0")) ...[
                Row(
                  children: [
                    Text(
                      "كان :",
                      style: TextStyle(
                        fontSize: 16,
                        color: Colors.grey,
                      ),
                    ),
                    SizedBox(width: 10),
                    Text(
                      regularPrice + 'currency'.tr,
                      style: TextStyle(
                        fontSize: 16,
                        color: Colors.grey,
                        decoration: TextDecoration.lineThrough,
                      ),
                    ),
                  ],
                ),
              ],
              SizedBox(height: 2),

              if (offerLimit != null && offerLimit > 0) ...[
                Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Text(
                      'ليك أنك تطلب ${offerLimit} بس!',
                      style: TextStyle(
                        fontSize: 18,
                        fontFamily: 'Arial',
                        color: Colors.black,
                      ),
                      textDirection: TextDirection.rtl,
                    ),
                    SizedBox(width: 10),
                    Icon(
                      Icons.star,
                      color: Color(0xFFF5A623),
                    ),
                  ],
                ),
              ],

              // Product Name
              // Text(
              //   productName ?? "????",
              //   style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
              // ),
              // SizedBox(height: 8),

              // Product Description
              // Text(
              //   description ?? '',
              //   style: TextStyle(fontSize: 16, color: Colors.grey[600]),
              // ),
              SizedBox(height: 6),

              // Quantity and Category Section
              Row(
                children: [
                  // Text(
                  //   "الكمية المتوفرة: $quantity",
                  //   style: TextStyle(fontSize: 14, color: Colors.grey),
                  // ),
                  // SizedBox(width: 20),
                  Text(
                    "الفئات:",
                    style: TextStyle(fontSize: 14, color: Colors.black),
                  ),
                  SizedBox(width: 10),
                  Text(
                    categories,
                    style: TextStyle(fontSize: 14, color: Colors.grey),
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }
}
