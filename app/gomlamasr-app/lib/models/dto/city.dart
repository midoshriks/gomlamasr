import 'package:gomlamasr/models/dto/area.dart';

class CityDto {
  final int id;
  final int stateId;
  final String nameAr;
  final String nameEn;
  final int price;
  final int maxWeight;
  final int overweightPrice;
  final bool active;
  final String? deletedAt;
  final List<AreaDto> areas;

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
    this.areas = const [],
  });

  factory CityDto.fromMap(Map<String, dynamic> map) {
    return CityDto(
      id: map['id'] ?? 0,
      stateId: map['state_id'] ?? 0,
      nameAr: map['name_ar'] ?? map['name'] ?? '',
      nameEn: map['name_en'] ?? map['name'] ?? '',
      price: map['price'] ?? 0,
      maxWeight: map['max_weight'] ?? 0,
      overweightPrice: map['overweight_price'] ?? 0,
      active: map['active'] == 1 || map['active'] == true,
      deletedAt: map['deleted_at'],
      areas: (map['areas'] as List<dynamic>? ?? [])
          .map((e) => AreaDto.fromMap(e))
          .toList(),
    );
  }

  @override
  bool operator ==(Object other) => other is CityDto && other.id == id;

  @override
  int get hashCode => id.hashCode;
}

// import 'package:gomlamasr/domain/location_filterViewModel.dart';
// import 'package:gomlamasr/models/dto/area.dart';

// class CityDto {
//   final int id;
//   final int stateId;
//   final String nameAr;
//   final String nameEn;
//   final int price; // سعر الشحن
//   final int maxWeight;
//   final int overweightPrice;
//   final bool active;
//   final String? deletedAt;
//   final List<AreaDto> areas; // ← جديد

//   CityDto({
//     required this.id,
//     required this.stateId,
//     required this.nameAr,
//     required this.nameEn,
//     required this.price,
//     required this.maxWeight,
//     required this.overweightPrice,
//     required this.active,
//     this.deletedAt,
//     this.areas = const [],
//   });

//   factory CityDto.fromMap(Map<String, dynamic> map) {
//     return CityDto(
//       id: map['id'],
//       stateId: map['state_id'],
//       nameAr: map['name_ar'] ?? '',
//       nameEn: map['name_en'] ?? '',
//       price: map['price'] ?? 0, // <- تأكد من جلب السعر من JSON
//       maxWeight: map['max_weight'] ?? 0,
//       overweightPrice: map['overweight_price'] ?? 0,
//       active: map['active'] == 1,
//       deletedAt: map['deleted_at'],
//       areas: (map['areas'] as List<dynamic>? ?? [])
//           .map((e) => AreaDto.fromMap(e))
//           .toList(),
//     );
//   }
// }

// // class CityDto {
// //   final int id;
// //   final String nameAr;
// //   final String nameEn;

// //   CityDto({
// //     required this.id,
// //     required this.nameAr,
// //     required this.nameEn,
// //   });

// //   factory CityDto.fromMap(Map<String, dynamic> map) {
// //     return CityDto(
// //       id: map['id'],
// //       nameAr: map['name_ar'] ?? '',
// //       nameEn: map['name_en'] ?? '',
// //     );
// //   }
// // }
