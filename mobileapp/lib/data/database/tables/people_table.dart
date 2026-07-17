import 'package:drift/drift.dart';

/// People table - base information for employees and customers
/// Matches ospos_people from VendBox database
class People extends Table {
  IntColumn get personId => integer().autoIncrement()();
  TextColumn get firstName => text().withLength(max: 255)();
  TextColumn get lastName => text().withLength(max: 255)();
  IntColumn get gender => integer().nullable()();
  TextColumn get phoneNumber => text().withLength(max: 255)();
  TextColumn get email => text().withLength(max: 255)();
  TextColumn get address1 => text().withLength(max: 255)();
  TextColumn get address2 => text().withLength(max: 255)();
  TextColumn get city => text().withLength(max: 255)();
  TextColumn get state => text().withLength(max: 255)();
  TextColumn get zip => text().withLength(max: 255)();
  TextColumn get country => text().withLength(max: 255)();
  TextColumn get comments => text()();
}
