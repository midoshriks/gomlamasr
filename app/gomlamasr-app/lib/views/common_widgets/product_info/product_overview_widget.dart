import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:get/get.dart';

class ProductOverviewWidget extends StatelessWidget {
  final String sellerImage;
  final String sellerName;
  final String productDescription;
  final double productRating;
  final int reviewsCount;
  final String partnerSince;
  final String positiveReviews;
  final String lowReturnRate;
  final String linearprogress;
  final String numberprogress;

  // Constructor لتحديد كل المدخلات
  const ProductOverviewWidget({
    Key? key,
    required this.sellerImage,
    required this.sellerName,
    required this.productDescription,
    required this.productRating,
    required this.reviewsCount,
    required this.partnerSince,
    required this.positiveReviews,
    required this.lowReturnRate,
    required this.linearprogress,
    required this.numberprogress,
  }) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return SingleChildScrollView(
      child: Padding(
        padding: const EdgeInsets.all(10),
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
                offset: const Offset(0, 3),
              ),
            ],
          ),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // قسم معلومات البائع
              Row(
                children: [
                  CircleAvatar(
                    radius: 25,
                    backgroundImage: sellerImage.startsWith('http')
                        ? CachedNetworkImageProvider(sellerImage)
                        : AssetImage(sellerImage) as ImageProvider,
                  ),
                  const SizedBox(width: 10),
                  Flexible(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          sellerName.tr,
                          style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                          ),
                          overflow: TextOverflow.ellipsis,
                        ),
                        Row(
                          children: [
                            Text(
                              '$reviewsCount تقييمات',
                              style:
                                  TextStyle(fontSize: 14, color: Colors.grey),
                              overflow: TextOverflow.ellipsis,
                            ),
                            const SizedBox(width: 5),
                            const Icon(
                              Icons.star,
                              color: Colors.yellow,
                              size: 16,
                            ),
                            Text(
                              '$productRating',
                              style:
                                  TextStyle(fontSize: 14, color: Colors.grey),
                            ),
                          ],
                        ),
                      ],
                    ),
                  ),
                ],
              ),
              // Row(
              //   children: [
              //     CircleAvatar(
              //       radius: 25,
              //       backgroundImage: sellerImage.startsWith('http')
              //           ? CachedNetworkImageProvider(sellerImage)
              //           : AssetImage(sellerImage) as ImageProvider,
              //     ),
              //     const SizedBox(width: 10),
              //     Column(
              //       crossAxisAlignment: CrossAxisAlignment.start,
              //       children: [
              //         Text(
              //           sellerName.tr,
              //           style: TextStyle(
              //             fontSize: 18,
              //             fontWeight: FontWeight.bold,
              //           ),
              //         ),
              //         Row(
              //           children: [
              //             Text(
              //               '$reviewsCount تقييمات',
              //               style: TextStyle(fontSize: 14, color: Colors.grey),
              //             ),
              //             const SizedBox(width: 5),
              //             const Icon(
              //               Icons.star,
              //               color: Colors.yellow,
              //               size: 16,
              //             ),
              //             Text(
              //               '$productRating',
              //               style: TextStyle(fontSize: 14, color: Colors.grey),
              //             ),
              //           ],
              //         ),
              //       ],
              //     ),
              //   ],
              // ),

              const SizedBox(height: 20),

              // قسم وصف المنتج
              const Text(
                'المنتج كما في الوصف',
                style: TextStyle(
                  fontSize: 16,
                  fontWeight: FontWeight.bold,
                ),
              ),
              const SizedBox(height: 5),
              Row(
                children: [
                  Icon(
                    Icons.check_circle,
                    color: Colors.green,
                    size: 20,
                  ),
                  const SizedBox(width: 5),
                  const Text(
                    'منتج كما في الوصف',
                    style: TextStyle(fontSize: 14, color: Colors.grey),
                  ),
                  const SizedBox(width: 10),
                  Expanded(
                    child: LinearProgressIndicator(
                      // value: 0.9,
                      value: double.parse(linearprogress),
                      backgroundColor: Colors.grey[300],
                      valueColor: AlwaysStoppedAnimation<Color>(Colors.green),
                    ),
                  ),
                  const SizedBox(width: 10),
                  Text(
                    numberprogress,
                    style: TextStyle(
                      fontSize: 14,
                      color: Colors.green,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 20),

              // قسم التفاصيل الأخرى
              Row(
                children: [
                  Icon(
                    Icons.access_time,
                    color: Colors.blue,
                    size: 20,
                  ),
                  const SizedBox(width: 5),
                  if (partnerSince.isNotEmpty) ...[
                    Text(
                      'شريك ' + 'app_name'.tr + ' منذ $partnerSince',
                      style: TextStyle(fontSize: 14, color: Colors.grey),
                    ),
                  ],
                  Text(
                    ' من ' + 'app_name'.tr,
                    style: TextStyle(fontSize: 14, color: Colors.grey),
                  ),
                ],
              ),
              const SizedBox(height: 10),
              Row(
                children: [
                  Icon(
                    Icons.thumb_up,
                    color: Colors.blue,
                    size: 20,
                  ),
                  const SizedBox(width: 5),
                  Text(
                    'أحدث التقييمات الإيجابية: $positiveReviews',
                    style: TextStyle(fontSize: 14, color: Colors.grey),
                  ),
                ],
              ),
              const SizedBox(height: 10),
              Row(
                children: [
                  Icon(
                    Icons.refresh,
                    color: Colors.red,
                    size: 20,
                  ),
                  const SizedBox(width: 5),
                  Text(
                    'معدلات إرجاع منخفضة: $lowReturnRate',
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
