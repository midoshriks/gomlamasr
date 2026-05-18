import 'package:gomlamasr/models/dto/city.dart';

class StateDto {
  final int id;
  final String nameAr;
  final String nameEn;
  final List<CityDto> cities;

  StateDto({
    required this.id,
    required this.nameAr,
    required this.nameEn,
    required this.cities,
  });

  factory StateDto.fromMap(Map<String, dynamic> map) {
    return StateDto(
      id: map['id'],
      nameAr: map['name_ar'] ?? map['name'] ?? '',
      nameEn: map['name_en'] ?? map['name'] ?? '',
      cities: (map['cities'] as List<dynamic>? ?? [])
          .map((e) => CityDto.fromMap(e))
          .toList(),
    );
  }

  @override
  bool operator ==(Object other) => other is StateDto && other.id == id;

  @override
  int get hashCode => id.hashCode;
}

// import 'package:gomlamasr/models/dto/city.dart';

// class StateDto {
//   final int id;
//   final String nameAr;
//   final String nameEn;
//   final List<CityDto> cities;

//   StateDto({
//     required this.id,
//     required this.nameAr,
//     required this.nameEn,
//     required this.cities,
//   });

//   factory StateDto.fromMap(Map<String, dynamic> map) {
//     return StateDto(
//       id: map['id'],
//       nameAr: map['name_ar'] ?? '',
//       nameEn: map['name_en'] ?? '',
//       cities: (map['cities'] as List<dynamic>? ?? [])
//           .map((e) => CityDto.fromMap(e))
//           .toList(),
//     );
//   }
// }

// // import 'package:gomlamasr/models/dto/city.dart';

// // class StateDto {
// //   final int id;
// //   final String nameAr;
// //   final String nameEn;
// //   final List<CityDto> cities;

// //   StateDto({
// //     required this.id,
// //     required this.nameAr,
// //     required this.nameEn,
// //     required this.cities,
// //   });

// //   factory StateDto.fromMap(Map<String, dynamic> map) {
// //     return StateDto(
// //       id: map['id'],
// //       nameAr: map['name_ar'] ?? '',
// //       nameEn: map['name_en'] ?? '',
// //       cities: (map['cities'] as List<dynamic>? ?? [])
// //           .map((e) => CityDto.fromMap(e))
// //           .toList(),
// //     );
// //   }
// // }
