class CityDto {
  final int id;
  final int stateId;
  final String nameAr;
  final String nameEn;
  final int price; // سعر الشحن
  final int maxWeight;
  final int overweightPrice;
  final bool active;
  final String? deletedAt;

  CityDto({
    required this.id,
    required this.stateId,
    required this.nameAr,
    required this.nameEn,
    required this.price,
    required this.maxWeight,
    required this.overweightPrice,
    required this.active,
    this.deletedAt,
  });

  factory CityDto.fromMap(Map<String, dynamic> map) {
    return CityDto(
      id: map['id'],
      stateId: map['state_id'],
      nameAr: map['name_ar'] ?? '',
      nameEn: map['name_en'] ?? '',
      price: map['price'] ?? 0, // <- تأكد من جلب السعر من JSON
      maxWeight: map['max_weight'] ?? 0,
      overweightPrice: map['overweight_price'] ?? 0,
      active: map['active'] == 1,
      deletedAt: map['deleted_at'],
    );
  }
}

// class CityDto {
//   final int id;
//   final String nameAr;
//   final String nameEn;

//   CityDto({
//     required this.id,
//     required this.nameAr,
//     required this.nameEn,
//   });

//   factory CityDto.fromMap(Map<String, dynamic> map) {
//     return CityDto(
//       id: map['id'],
//       nameAr: map['name_ar'] ?? '',
//       nameEn: map['name_en'] ?? '',
//     );
//   }
// }
