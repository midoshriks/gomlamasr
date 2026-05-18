class AreaDto {
  final int id;
  final String name;

  AreaDto({required this.id, required this.name});

  factory AreaDto.fromMap(Map<String, dynamic> map) {
    return AreaDto(
      id: map['id'],
      name: map['name'] ?? map['name_ar'] ?? '',
    );
  }

  @override
  bool operator ==(Object other) => other is AreaDto && other.id == id;

  @override
  int get hashCode => id.hashCode;
}
