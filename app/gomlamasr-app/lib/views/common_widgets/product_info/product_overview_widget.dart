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
  final VoidCallback? onSellerTap; // ✅ جديد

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
    this.onSellerTap, // ✅ جديد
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
              // ✅ seller row قابل للضغط
              InkWell(
                onTap: onSellerTap,
                borderRadius: BorderRadius.circular(8),
                child: Padding(
                  padding: const EdgeInsets.symmetric(vertical: 4),
                  child: Row(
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
                              style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.bold,
                              ),
                              overflow: TextOverflow.ellipsis,
                            ),
                            Row(
                              children: [
                                Text(
                                  '$reviewsCount تقييمات',
                                  style: const TextStyle(
                                      fontSize: 14, color: Colors.grey),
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
                                  style: const TextStyle(
                                      fontSize: 14, color: Colors.grey),
                                ),
                              ],
                            ),
                          ],
                        ),
                      ),
                      // ✅ سهم يوضح إنه clickable
                      if (onSellerTap != null)
                        const Icon(
                          Icons.arrow_forward_ios,
                          size: 16,
                          color: Colors.grey,
                        ),
                    ],
                  ),
                ),
              ),

              const SizedBox(height: 20),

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
                  const Icon(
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
                      value: double.parse(linearprogress),
                      backgroundColor: Colors.grey[300],
                      valueColor:
                          const AlwaysStoppedAnimation<Color>(Colors.green),
                    ),
                  ),
                  const SizedBox(width: 10),
                  Text(
                    numberprogress,
                    style: const TextStyle(
                      fontSize: 14,
                      color: Colors.green,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 20),

              Row(
                children: [
                  const Icon(
                    Icons.access_time,
                    color: Colors.blue,
                    size: 20,
                  ),
                  const SizedBox(width: 5),
                  if (partnerSince.isNotEmpty) ...[
                    Text(
                      'شريك ' + 'app_name'.tr + ' منذ $partnerSince',
                      style: const TextStyle(fontSize: 14, color: Colors.grey),
                    ),
                  ],
                  Text(
                    ' من ' + 'app_name'.tr,
                    style: const TextStyle(fontSize: 14, color: Colors.grey),
                  ),
                ],
              ),
              const SizedBox(height: 10),
              Row(
                children: [
                  const Icon(
                    Icons.thumb_up,
                    color: Colors.blue,
                    size: 20,
                  ),
                  const SizedBox(width: 5),
                  Text(
                    'أحدث التقييمات الإيجابية: $positiveReviews',
                    style: const TextStyle(fontSize: 14, color: Colors.grey),
                  ),
                ],
              ),
              const SizedBox(height: 10),
              Row(
                children: [
                  const Icon(
                    Icons.refresh,
                    color: Colors.red,
                    size: 20,
                  ),
                  const SizedBox(width: 5),
                  Text(
                    'معدلات إرجاع منخفضة: $lowReturnRate',
                    style: const TextStyle(fontSize: 14, color: Colors.grey),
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
