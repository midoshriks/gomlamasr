class OrderRequest {
  final String name;
  final String phone;
  final String phone2;
  final int stateId;
  final int cityId;
  final String street;
  final String home;
  final String flat;
  final String note;
  final List<Map<String, dynamic>> products;
  final String brand;

  OrderRequest({
    required this.name,
    required this.phone,
    required this.phone2,
    required this.stateId,
    required this.cityId,
    required this.street,
    required this.home,
    required this.flat,
    required this.note,
    required this.products,
    required this.brand,
  });

  Map<String, dynamic> toJson() {
    return {
      'name': name,
      'phone': phone,
      'phone_2': phone2,
      'state_id': stateId,
      'city_id': cityId,
      'street': street,
      'home': home,
      'flat': flat,
      'note': note,
      'product': products,
      'brand': brand,
    };
  }
}
