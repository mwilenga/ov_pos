// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'app_database.dart';

// ignore_for_file: type=lint
class $PeopleTable extends People with TableInfo<$PeopleTable, PeopleData> {
  @override
  final GeneratedDatabase attachedDatabase;
  final String? _alias;
  $PeopleTable(this.attachedDatabase, [this._alias]);
  static const VerificationMeta _personIdMeta = const VerificationMeta(
    'personId',
  );
  @override
  late final GeneratedColumn<int> personId = GeneratedColumn<int>(
    'person_id',
    aliasedName,
    false,
    hasAutoIncrement: true,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
    defaultConstraints: GeneratedColumn.constraintIsAlways(
      'PRIMARY KEY AUTOINCREMENT',
    ),
  );
  static const VerificationMeta _firstNameMeta = const VerificationMeta(
    'firstName',
  );
  @override
  late final GeneratedColumn<String> firstName = GeneratedColumn<String>(
    'first_name',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _lastNameMeta = const VerificationMeta(
    'lastName',
  );
  @override
  late final GeneratedColumn<String> lastName = GeneratedColumn<String>(
    'last_name',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _genderMeta = const VerificationMeta('gender');
  @override
  late final GeneratedColumn<int> gender = GeneratedColumn<int>(
    'gender',
    aliasedName,
    true,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _phoneNumberMeta = const VerificationMeta(
    'phoneNumber',
  );
  @override
  late final GeneratedColumn<String> phoneNumber = GeneratedColumn<String>(
    'phone_number',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _emailMeta = const VerificationMeta('email');
  @override
  late final GeneratedColumn<String> email = GeneratedColumn<String>(
    'email',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _address1Meta = const VerificationMeta(
    'address1',
  );
  @override
  late final GeneratedColumn<String> address1 = GeneratedColumn<String>(
    'address1',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _address2Meta = const VerificationMeta(
    'address2',
  );
  @override
  late final GeneratedColumn<String> address2 = GeneratedColumn<String>(
    'address2',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _cityMeta = const VerificationMeta('city');
  @override
  late final GeneratedColumn<String> city = GeneratedColumn<String>(
    'city',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _stateMeta = const VerificationMeta('state');
  @override
  late final GeneratedColumn<String> state = GeneratedColumn<String>(
    'state',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _zipMeta = const VerificationMeta('zip');
  @override
  late final GeneratedColumn<String> zip = GeneratedColumn<String>(
    'zip',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _countryMeta = const VerificationMeta(
    'country',
  );
  @override
  late final GeneratedColumn<String> country = GeneratedColumn<String>(
    'country',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _commentsMeta = const VerificationMeta(
    'comments',
  );
  @override
  late final GeneratedColumn<String> comments = GeneratedColumn<String>(
    'comments',
    aliasedName,
    false,
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  @override
  List<GeneratedColumn> get $columns => [
    personId,
    firstName,
    lastName,
    gender,
    phoneNumber,
    email,
    address1,
    address2,
    city,
    state,
    zip,
    country,
    comments,
  ];
  @override
  String get aliasedName => _alias ?? actualTableName;
  @override
  String get actualTableName => $name;
  static const String $name = 'people';
  @override
  VerificationContext validateIntegrity(
    Insertable<PeopleData> instance, {
    bool isInserting = false,
  }) {
    final context = VerificationContext();
    final data = instance.toColumns(true);
    if (data.containsKey('person_id')) {
      context.handle(
        _personIdMeta,
        personId.isAcceptableOrUnknown(data['person_id']!, _personIdMeta),
      );
    }
    if (data.containsKey('first_name')) {
      context.handle(
        _firstNameMeta,
        firstName.isAcceptableOrUnknown(data['first_name']!, _firstNameMeta),
      );
    } else if (isInserting) {
      context.missing(_firstNameMeta);
    }
    if (data.containsKey('last_name')) {
      context.handle(
        _lastNameMeta,
        lastName.isAcceptableOrUnknown(data['last_name']!, _lastNameMeta),
      );
    } else if (isInserting) {
      context.missing(_lastNameMeta);
    }
    if (data.containsKey('gender')) {
      context.handle(
        _genderMeta,
        gender.isAcceptableOrUnknown(data['gender']!, _genderMeta),
      );
    }
    if (data.containsKey('phone_number')) {
      context.handle(
        _phoneNumberMeta,
        phoneNumber.isAcceptableOrUnknown(
          data['phone_number']!,
          _phoneNumberMeta,
        ),
      );
    } else if (isInserting) {
      context.missing(_phoneNumberMeta);
    }
    if (data.containsKey('email')) {
      context.handle(
        _emailMeta,
        email.isAcceptableOrUnknown(data['email']!, _emailMeta),
      );
    } else if (isInserting) {
      context.missing(_emailMeta);
    }
    if (data.containsKey('address1')) {
      context.handle(
        _address1Meta,
        address1.isAcceptableOrUnknown(data['address1']!, _address1Meta),
      );
    } else if (isInserting) {
      context.missing(_address1Meta);
    }
    if (data.containsKey('address2')) {
      context.handle(
        _address2Meta,
        address2.isAcceptableOrUnknown(data['address2']!, _address2Meta),
      );
    } else if (isInserting) {
      context.missing(_address2Meta);
    }
    if (data.containsKey('city')) {
      context.handle(
        _cityMeta,
        city.isAcceptableOrUnknown(data['city']!, _cityMeta),
      );
    } else if (isInserting) {
      context.missing(_cityMeta);
    }
    if (data.containsKey('state')) {
      context.handle(
        _stateMeta,
        state.isAcceptableOrUnknown(data['state']!, _stateMeta),
      );
    } else if (isInserting) {
      context.missing(_stateMeta);
    }
    if (data.containsKey('zip')) {
      context.handle(
        _zipMeta,
        zip.isAcceptableOrUnknown(data['zip']!, _zipMeta),
      );
    } else if (isInserting) {
      context.missing(_zipMeta);
    }
    if (data.containsKey('country')) {
      context.handle(
        _countryMeta,
        country.isAcceptableOrUnknown(data['country']!, _countryMeta),
      );
    } else if (isInserting) {
      context.missing(_countryMeta);
    }
    if (data.containsKey('comments')) {
      context.handle(
        _commentsMeta,
        comments.isAcceptableOrUnknown(data['comments']!, _commentsMeta),
      );
    } else if (isInserting) {
      context.missing(_commentsMeta);
    }
    return context;
  }

  @override
  Set<GeneratedColumn> get $primaryKey => {personId};
  @override
  PeopleData map(Map<String, dynamic> data, {String? tablePrefix}) {
    final effectivePrefix = tablePrefix != null ? '$tablePrefix.' : '';
    return PeopleData(
      personId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}person_id'],
      )!,
      firstName: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}first_name'],
      )!,
      lastName: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}last_name'],
      )!,
      gender: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}gender'],
      ),
      phoneNumber: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}phone_number'],
      )!,
      email: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}email'],
      )!,
      address1: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}address1'],
      )!,
      address2: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}address2'],
      )!,
      city: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}city'],
      )!,
      state: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}state'],
      )!,
      zip: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}zip'],
      )!,
      country: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}country'],
      )!,
      comments: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}comments'],
      )!,
    );
  }

  @override
  $PeopleTable createAlias(String alias) {
    return $PeopleTable(attachedDatabase, alias);
  }
}

class PeopleData extends DataClass implements Insertable<PeopleData> {
  final int personId;
  final String firstName;
  final String lastName;
  final int? gender;
  final String phoneNumber;
  final String email;
  final String address1;
  final String address2;
  final String city;
  final String state;
  final String zip;
  final String country;
  final String comments;
  const PeopleData({
    required this.personId,
    required this.firstName,
    required this.lastName,
    this.gender,
    required this.phoneNumber,
    required this.email,
    required this.address1,
    required this.address2,
    required this.city,
    required this.state,
    required this.zip,
    required this.country,
    required this.comments,
  });
  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    map['person_id'] = Variable<int>(personId);
    map['first_name'] = Variable<String>(firstName);
    map['last_name'] = Variable<String>(lastName);
    if (!nullToAbsent || gender != null) {
      map['gender'] = Variable<int>(gender);
    }
    map['phone_number'] = Variable<String>(phoneNumber);
    map['email'] = Variable<String>(email);
    map['address1'] = Variable<String>(address1);
    map['address2'] = Variable<String>(address2);
    map['city'] = Variable<String>(city);
    map['state'] = Variable<String>(state);
    map['zip'] = Variable<String>(zip);
    map['country'] = Variable<String>(country);
    map['comments'] = Variable<String>(comments);
    return map;
  }

  PeopleCompanion toCompanion(bool nullToAbsent) {
    return PeopleCompanion(
      personId: Value(personId),
      firstName: Value(firstName),
      lastName: Value(lastName),
      gender: gender == null && nullToAbsent
          ? const Value.absent()
          : Value(gender),
      phoneNumber: Value(phoneNumber),
      email: Value(email),
      address1: Value(address1),
      address2: Value(address2),
      city: Value(city),
      state: Value(state),
      zip: Value(zip),
      country: Value(country),
      comments: Value(comments),
    );
  }

  factory PeopleData.fromJson(
    Map<String, dynamic> json, {
    ValueSerializer? serializer,
  }) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return PeopleData(
      personId: serializer.fromJson<int>(json['personId']),
      firstName: serializer.fromJson<String>(json['firstName']),
      lastName: serializer.fromJson<String>(json['lastName']),
      gender: serializer.fromJson<int?>(json['gender']),
      phoneNumber: serializer.fromJson<String>(json['phoneNumber']),
      email: serializer.fromJson<String>(json['email']),
      address1: serializer.fromJson<String>(json['address1']),
      address2: serializer.fromJson<String>(json['address2']),
      city: serializer.fromJson<String>(json['city']),
      state: serializer.fromJson<String>(json['state']),
      zip: serializer.fromJson<String>(json['zip']),
      country: serializer.fromJson<String>(json['country']),
      comments: serializer.fromJson<String>(json['comments']),
    );
  }
  @override
  Map<String, dynamic> toJson({ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return <String, dynamic>{
      'personId': serializer.toJson<int>(personId),
      'firstName': serializer.toJson<String>(firstName),
      'lastName': serializer.toJson<String>(lastName),
      'gender': serializer.toJson<int?>(gender),
      'phoneNumber': serializer.toJson<String>(phoneNumber),
      'email': serializer.toJson<String>(email),
      'address1': serializer.toJson<String>(address1),
      'address2': serializer.toJson<String>(address2),
      'city': serializer.toJson<String>(city),
      'state': serializer.toJson<String>(state),
      'zip': serializer.toJson<String>(zip),
      'country': serializer.toJson<String>(country),
      'comments': serializer.toJson<String>(comments),
    };
  }

  PeopleData copyWith({
    int? personId,
    String? firstName,
    String? lastName,
    Value<int?> gender = const Value.absent(),
    String? phoneNumber,
    String? email,
    String? address1,
    String? address2,
    String? city,
    String? state,
    String? zip,
    String? country,
    String? comments,
  }) => PeopleData(
    personId: personId ?? this.personId,
    firstName: firstName ?? this.firstName,
    lastName: lastName ?? this.lastName,
    gender: gender.present ? gender.value : this.gender,
    phoneNumber: phoneNumber ?? this.phoneNumber,
    email: email ?? this.email,
    address1: address1 ?? this.address1,
    address2: address2 ?? this.address2,
    city: city ?? this.city,
    state: state ?? this.state,
    zip: zip ?? this.zip,
    country: country ?? this.country,
    comments: comments ?? this.comments,
  );
  PeopleData copyWithCompanion(PeopleCompanion data) {
    return PeopleData(
      personId: data.personId.present ? data.personId.value : this.personId,
      firstName: data.firstName.present ? data.firstName.value : this.firstName,
      lastName: data.lastName.present ? data.lastName.value : this.lastName,
      gender: data.gender.present ? data.gender.value : this.gender,
      phoneNumber: data.phoneNumber.present
          ? data.phoneNumber.value
          : this.phoneNumber,
      email: data.email.present ? data.email.value : this.email,
      address1: data.address1.present ? data.address1.value : this.address1,
      address2: data.address2.present ? data.address2.value : this.address2,
      city: data.city.present ? data.city.value : this.city,
      state: data.state.present ? data.state.value : this.state,
      zip: data.zip.present ? data.zip.value : this.zip,
      country: data.country.present ? data.country.value : this.country,
      comments: data.comments.present ? data.comments.value : this.comments,
    );
  }

  @override
  String toString() {
    return (StringBuffer('PeopleData(')
          ..write('personId: $personId, ')
          ..write('firstName: $firstName, ')
          ..write('lastName: $lastName, ')
          ..write('gender: $gender, ')
          ..write('phoneNumber: $phoneNumber, ')
          ..write('email: $email, ')
          ..write('address1: $address1, ')
          ..write('address2: $address2, ')
          ..write('city: $city, ')
          ..write('state: $state, ')
          ..write('zip: $zip, ')
          ..write('country: $country, ')
          ..write('comments: $comments')
          ..write(')'))
        .toString();
  }

  @override
  int get hashCode => Object.hash(
    personId,
    firstName,
    lastName,
    gender,
    phoneNumber,
    email,
    address1,
    address2,
    city,
    state,
    zip,
    country,
    comments,
  );
  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      (other is PeopleData &&
          other.personId == this.personId &&
          other.firstName == this.firstName &&
          other.lastName == this.lastName &&
          other.gender == this.gender &&
          other.phoneNumber == this.phoneNumber &&
          other.email == this.email &&
          other.address1 == this.address1 &&
          other.address2 == this.address2 &&
          other.city == this.city &&
          other.state == this.state &&
          other.zip == this.zip &&
          other.country == this.country &&
          other.comments == this.comments);
}

class PeopleCompanion extends UpdateCompanion<PeopleData> {
  final Value<int> personId;
  final Value<String> firstName;
  final Value<String> lastName;
  final Value<int?> gender;
  final Value<String> phoneNumber;
  final Value<String> email;
  final Value<String> address1;
  final Value<String> address2;
  final Value<String> city;
  final Value<String> state;
  final Value<String> zip;
  final Value<String> country;
  final Value<String> comments;
  const PeopleCompanion({
    this.personId = const Value.absent(),
    this.firstName = const Value.absent(),
    this.lastName = const Value.absent(),
    this.gender = const Value.absent(),
    this.phoneNumber = const Value.absent(),
    this.email = const Value.absent(),
    this.address1 = const Value.absent(),
    this.address2 = const Value.absent(),
    this.city = const Value.absent(),
    this.state = const Value.absent(),
    this.zip = const Value.absent(),
    this.country = const Value.absent(),
    this.comments = const Value.absent(),
  });
  PeopleCompanion.insert({
    this.personId = const Value.absent(),
    required String firstName,
    required String lastName,
    this.gender = const Value.absent(),
    required String phoneNumber,
    required String email,
    required String address1,
    required String address2,
    required String city,
    required String state,
    required String zip,
    required String country,
    required String comments,
  }) : firstName = Value(firstName),
       lastName = Value(lastName),
       phoneNumber = Value(phoneNumber),
       email = Value(email),
       address1 = Value(address1),
       address2 = Value(address2),
       city = Value(city),
       state = Value(state),
       zip = Value(zip),
       country = Value(country),
       comments = Value(comments);
  static Insertable<PeopleData> custom({
    Expression<int>? personId,
    Expression<String>? firstName,
    Expression<String>? lastName,
    Expression<int>? gender,
    Expression<String>? phoneNumber,
    Expression<String>? email,
    Expression<String>? address1,
    Expression<String>? address2,
    Expression<String>? city,
    Expression<String>? state,
    Expression<String>? zip,
    Expression<String>? country,
    Expression<String>? comments,
  }) {
    return RawValuesInsertable({
      if (personId != null) 'person_id': personId,
      if (firstName != null) 'first_name': firstName,
      if (lastName != null) 'last_name': lastName,
      if (gender != null) 'gender': gender,
      if (phoneNumber != null) 'phone_number': phoneNumber,
      if (email != null) 'email': email,
      if (address1 != null) 'address1': address1,
      if (address2 != null) 'address2': address2,
      if (city != null) 'city': city,
      if (state != null) 'state': state,
      if (zip != null) 'zip': zip,
      if (country != null) 'country': country,
      if (comments != null) 'comments': comments,
    });
  }

  PeopleCompanion copyWith({
    Value<int>? personId,
    Value<String>? firstName,
    Value<String>? lastName,
    Value<int?>? gender,
    Value<String>? phoneNumber,
    Value<String>? email,
    Value<String>? address1,
    Value<String>? address2,
    Value<String>? city,
    Value<String>? state,
    Value<String>? zip,
    Value<String>? country,
    Value<String>? comments,
  }) {
    return PeopleCompanion(
      personId: personId ?? this.personId,
      firstName: firstName ?? this.firstName,
      lastName: lastName ?? this.lastName,
      gender: gender ?? this.gender,
      phoneNumber: phoneNumber ?? this.phoneNumber,
      email: email ?? this.email,
      address1: address1 ?? this.address1,
      address2: address2 ?? this.address2,
      city: city ?? this.city,
      state: state ?? this.state,
      zip: zip ?? this.zip,
      country: country ?? this.country,
      comments: comments ?? this.comments,
    );
  }

  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    if (personId.present) {
      map['person_id'] = Variable<int>(personId.value);
    }
    if (firstName.present) {
      map['first_name'] = Variable<String>(firstName.value);
    }
    if (lastName.present) {
      map['last_name'] = Variable<String>(lastName.value);
    }
    if (gender.present) {
      map['gender'] = Variable<int>(gender.value);
    }
    if (phoneNumber.present) {
      map['phone_number'] = Variable<String>(phoneNumber.value);
    }
    if (email.present) {
      map['email'] = Variable<String>(email.value);
    }
    if (address1.present) {
      map['address1'] = Variable<String>(address1.value);
    }
    if (address2.present) {
      map['address2'] = Variable<String>(address2.value);
    }
    if (city.present) {
      map['city'] = Variable<String>(city.value);
    }
    if (state.present) {
      map['state'] = Variable<String>(state.value);
    }
    if (zip.present) {
      map['zip'] = Variable<String>(zip.value);
    }
    if (country.present) {
      map['country'] = Variable<String>(country.value);
    }
    if (comments.present) {
      map['comments'] = Variable<String>(comments.value);
    }
    return map;
  }

  @override
  String toString() {
    return (StringBuffer('PeopleCompanion(')
          ..write('personId: $personId, ')
          ..write('firstName: $firstName, ')
          ..write('lastName: $lastName, ')
          ..write('gender: $gender, ')
          ..write('phoneNumber: $phoneNumber, ')
          ..write('email: $email, ')
          ..write('address1: $address1, ')
          ..write('address2: $address2, ')
          ..write('city: $city, ')
          ..write('state: $state, ')
          ..write('zip: $zip, ')
          ..write('country: $country, ')
          ..write('comments: $comments')
          ..write(')'))
        .toString();
  }
}

class $EmployeesTable extends Employees
    with TableInfo<$EmployeesTable, Employee> {
  @override
  final GeneratedDatabase attachedDatabase;
  final String? _alias;
  $EmployeesTable(this.attachedDatabase, [this._alias]);
  static const VerificationMeta _personIdMeta = const VerificationMeta(
    'personId',
  );
  @override
  late final GeneratedColumn<int> personId = GeneratedColumn<int>(
    'person_id',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _usernameMeta = const VerificationMeta(
    'username',
  );
  @override
  late final GeneratedColumn<String> username = GeneratedColumn<String>(
    'username',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
    defaultConstraints: GeneratedColumn.constraintIsAlways('UNIQUE'),
  );
  static const VerificationMeta _deletedMeta = const VerificationMeta(
    'deleted',
  );
  @override
  late final GeneratedColumn<int> deleted = GeneratedColumn<int>(
    'deleted',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
    defaultValue: const Constant(0),
  );
  static const VerificationMeta _languageMeta = const VerificationMeta(
    'language',
  );
  @override
  late final GeneratedColumn<String> language = GeneratedColumn<String>(
    'language',
    aliasedName,
    true,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 48),
    type: DriftSqlType.string,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _languageCodeMeta = const VerificationMeta(
    'languageCode',
  );
  @override
  late final GeneratedColumn<String> languageCode = GeneratedColumn<String>(
    'language_code',
    aliasedName,
    true,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 8),
    type: DriftSqlType.string,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _firstNameMeta = const VerificationMeta(
    'firstName',
  );
  @override
  late final GeneratedColumn<String> firstName = GeneratedColumn<String>(
    'first_name',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _lastNameMeta = const VerificationMeta(
    'lastName',
  );
  @override
  late final GeneratedColumn<String> lastName = GeneratedColumn<String>(
    'last_name',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _emailMeta = const VerificationMeta('email');
  @override
  late final GeneratedColumn<String> email = GeneratedColumn<String>(
    'email',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _syncedMeta = const VerificationMeta('synced');
  @override
  late final GeneratedColumn<bool> synced = GeneratedColumn<bool>(
    'synced',
    aliasedName,
    false,
    type: DriftSqlType.bool,
    requiredDuringInsert: false,
    defaultConstraints: GeneratedColumn.constraintIsAlways(
      'CHECK ("synced" IN (0, 1))',
    ),
    defaultValue: const Constant(true),
  );
  static const VerificationMeta _lastSyncedAtMeta = const VerificationMeta(
    'lastSyncedAt',
  );
  @override
  late final GeneratedColumn<DateTime> lastSyncedAt = GeneratedColumn<DateTime>(
    'last_synced_at',
    aliasedName,
    true,
    type: DriftSqlType.dateTime,
    requiredDuringInsert: false,
  );
  @override
  List<GeneratedColumn> get $columns => [
    personId,
    username,
    deleted,
    language,
    languageCode,
    firstName,
    lastName,
    email,
    synced,
    lastSyncedAt,
  ];
  @override
  String get aliasedName => _alias ?? actualTableName;
  @override
  String get actualTableName => $name;
  static const String $name = 'employees';
  @override
  VerificationContext validateIntegrity(
    Insertable<Employee> instance, {
    bool isInserting = false,
  }) {
    final context = VerificationContext();
    final data = instance.toColumns(true);
    if (data.containsKey('person_id')) {
      context.handle(
        _personIdMeta,
        personId.isAcceptableOrUnknown(data['person_id']!, _personIdMeta),
      );
    }
    if (data.containsKey('username')) {
      context.handle(
        _usernameMeta,
        username.isAcceptableOrUnknown(data['username']!, _usernameMeta),
      );
    } else if (isInserting) {
      context.missing(_usernameMeta);
    }
    if (data.containsKey('deleted')) {
      context.handle(
        _deletedMeta,
        deleted.isAcceptableOrUnknown(data['deleted']!, _deletedMeta),
      );
    }
    if (data.containsKey('language')) {
      context.handle(
        _languageMeta,
        language.isAcceptableOrUnknown(data['language']!, _languageMeta),
      );
    }
    if (data.containsKey('language_code')) {
      context.handle(
        _languageCodeMeta,
        languageCode.isAcceptableOrUnknown(
          data['language_code']!,
          _languageCodeMeta,
        ),
      );
    }
    if (data.containsKey('first_name')) {
      context.handle(
        _firstNameMeta,
        firstName.isAcceptableOrUnknown(data['first_name']!, _firstNameMeta),
      );
    } else if (isInserting) {
      context.missing(_firstNameMeta);
    }
    if (data.containsKey('last_name')) {
      context.handle(
        _lastNameMeta,
        lastName.isAcceptableOrUnknown(data['last_name']!, _lastNameMeta),
      );
    } else if (isInserting) {
      context.missing(_lastNameMeta);
    }
    if (data.containsKey('email')) {
      context.handle(
        _emailMeta,
        email.isAcceptableOrUnknown(data['email']!, _emailMeta),
      );
    } else if (isInserting) {
      context.missing(_emailMeta);
    }
    if (data.containsKey('synced')) {
      context.handle(
        _syncedMeta,
        synced.isAcceptableOrUnknown(data['synced']!, _syncedMeta),
      );
    }
    if (data.containsKey('last_synced_at')) {
      context.handle(
        _lastSyncedAtMeta,
        lastSyncedAt.isAcceptableOrUnknown(
          data['last_synced_at']!,
          _lastSyncedAtMeta,
        ),
      );
    }
    return context;
  }

  @override
  Set<GeneratedColumn> get $primaryKey => {personId};
  @override
  Employee map(Map<String, dynamic> data, {String? tablePrefix}) {
    final effectivePrefix = tablePrefix != null ? '$tablePrefix.' : '';
    return Employee(
      personId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}person_id'],
      )!,
      username: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}username'],
      )!,
      deleted: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}deleted'],
      )!,
      language: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}language'],
      ),
      languageCode: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}language_code'],
      ),
      firstName: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}first_name'],
      )!,
      lastName: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}last_name'],
      )!,
      email: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}email'],
      )!,
      synced: attachedDatabase.typeMapping.read(
        DriftSqlType.bool,
        data['${effectivePrefix}synced'],
      )!,
      lastSyncedAt: attachedDatabase.typeMapping.read(
        DriftSqlType.dateTime,
        data['${effectivePrefix}last_synced_at'],
      ),
    );
  }

  @override
  $EmployeesTable createAlias(String alias) {
    return $EmployeesTable(attachedDatabase, alias);
  }
}

class Employee extends DataClass implements Insertable<Employee> {
  final int personId;
  final String username;
  final int deleted;
  final String? language;
  final String? languageCode;
  final String firstName;
  final String lastName;
  final String email;
  final bool synced;
  final DateTime? lastSyncedAt;
  const Employee({
    required this.personId,
    required this.username,
    required this.deleted,
    this.language,
    this.languageCode,
    required this.firstName,
    required this.lastName,
    required this.email,
    required this.synced,
    this.lastSyncedAt,
  });
  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    map['person_id'] = Variable<int>(personId);
    map['username'] = Variable<String>(username);
    map['deleted'] = Variable<int>(deleted);
    if (!nullToAbsent || language != null) {
      map['language'] = Variable<String>(language);
    }
    if (!nullToAbsent || languageCode != null) {
      map['language_code'] = Variable<String>(languageCode);
    }
    map['first_name'] = Variable<String>(firstName);
    map['last_name'] = Variable<String>(lastName);
    map['email'] = Variable<String>(email);
    map['synced'] = Variable<bool>(synced);
    if (!nullToAbsent || lastSyncedAt != null) {
      map['last_synced_at'] = Variable<DateTime>(lastSyncedAt);
    }
    return map;
  }

  EmployeesCompanion toCompanion(bool nullToAbsent) {
    return EmployeesCompanion(
      personId: Value(personId),
      username: Value(username),
      deleted: Value(deleted),
      language: language == null && nullToAbsent
          ? const Value.absent()
          : Value(language),
      languageCode: languageCode == null && nullToAbsent
          ? const Value.absent()
          : Value(languageCode),
      firstName: Value(firstName),
      lastName: Value(lastName),
      email: Value(email),
      synced: Value(synced),
      lastSyncedAt: lastSyncedAt == null && nullToAbsent
          ? const Value.absent()
          : Value(lastSyncedAt),
    );
  }

  factory Employee.fromJson(
    Map<String, dynamic> json, {
    ValueSerializer? serializer,
  }) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return Employee(
      personId: serializer.fromJson<int>(json['personId']),
      username: serializer.fromJson<String>(json['username']),
      deleted: serializer.fromJson<int>(json['deleted']),
      language: serializer.fromJson<String?>(json['language']),
      languageCode: serializer.fromJson<String?>(json['languageCode']),
      firstName: serializer.fromJson<String>(json['firstName']),
      lastName: serializer.fromJson<String>(json['lastName']),
      email: serializer.fromJson<String>(json['email']),
      synced: serializer.fromJson<bool>(json['synced']),
      lastSyncedAt: serializer.fromJson<DateTime?>(json['lastSyncedAt']),
    );
  }
  @override
  Map<String, dynamic> toJson({ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return <String, dynamic>{
      'personId': serializer.toJson<int>(personId),
      'username': serializer.toJson<String>(username),
      'deleted': serializer.toJson<int>(deleted),
      'language': serializer.toJson<String?>(language),
      'languageCode': serializer.toJson<String?>(languageCode),
      'firstName': serializer.toJson<String>(firstName),
      'lastName': serializer.toJson<String>(lastName),
      'email': serializer.toJson<String>(email),
      'synced': serializer.toJson<bool>(synced),
      'lastSyncedAt': serializer.toJson<DateTime?>(lastSyncedAt),
    };
  }

  Employee copyWith({
    int? personId,
    String? username,
    int? deleted,
    Value<String?> language = const Value.absent(),
    Value<String?> languageCode = const Value.absent(),
    String? firstName,
    String? lastName,
    String? email,
    bool? synced,
    Value<DateTime?> lastSyncedAt = const Value.absent(),
  }) => Employee(
    personId: personId ?? this.personId,
    username: username ?? this.username,
    deleted: deleted ?? this.deleted,
    language: language.present ? language.value : this.language,
    languageCode: languageCode.present ? languageCode.value : this.languageCode,
    firstName: firstName ?? this.firstName,
    lastName: lastName ?? this.lastName,
    email: email ?? this.email,
    synced: synced ?? this.synced,
    lastSyncedAt: lastSyncedAt.present ? lastSyncedAt.value : this.lastSyncedAt,
  );
  Employee copyWithCompanion(EmployeesCompanion data) {
    return Employee(
      personId: data.personId.present ? data.personId.value : this.personId,
      username: data.username.present ? data.username.value : this.username,
      deleted: data.deleted.present ? data.deleted.value : this.deleted,
      language: data.language.present ? data.language.value : this.language,
      languageCode: data.languageCode.present
          ? data.languageCode.value
          : this.languageCode,
      firstName: data.firstName.present ? data.firstName.value : this.firstName,
      lastName: data.lastName.present ? data.lastName.value : this.lastName,
      email: data.email.present ? data.email.value : this.email,
      synced: data.synced.present ? data.synced.value : this.synced,
      lastSyncedAt: data.lastSyncedAt.present
          ? data.lastSyncedAt.value
          : this.lastSyncedAt,
    );
  }

  @override
  String toString() {
    return (StringBuffer('Employee(')
          ..write('personId: $personId, ')
          ..write('username: $username, ')
          ..write('deleted: $deleted, ')
          ..write('language: $language, ')
          ..write('languageCode: $languageCode, ')
          ..write('firstName: $firstName, ')
          ..write('lastName: $lastName, ')
          ..write('email: $email, ')
          ..write('synced: $synced, ')
          ..write('lastSyncedAt: $lastSyncedAt')
          ..write(')'))
        .toString();
  }

  @override
  int get hashCode => Object.hash(
    personId,
    username,
    deleted,
    language,
    languageCode,
    firstName,
    lastName,
    email,
    synced,
    lastSyncedAt,
  );
  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      (other is Employee &&
          other.personId == this.personId &&
          other.username == this.username &&
          other.deleted == this.deleted &&
          other.language == this.language &&
          other.languageCode == this.languageCode &&
          other.firstName == this.firstName &&
          other.lastName == this.lastName &&
          other.email == this.email &&
          other.synced == this.synced &&
          other.lastSyncedAt == this.lastSyncedAt);
}

class EmployeesCompanion extends UpdateCompanion<Employee> {
  final Value<int> personId;
  final Value<String> username;
  final Value<int> deleted;
  final Value<String?> language;
  final Value<String?> languageCode;
  final Value<String> firstName;
  final Value<String> lastName;
  final Value<String> email;
  final Value<bool> synced;
  final Value<DateTime?> lastSyncedAt;
  const EmployeesCompanion({
    this.personId = const Value.absent(),
    this.username = const Value.absent(),
    this.deleted = const Value.absent(),
    this.language = const Value.absent(),
    this.languageCode = const Value.absent(),
    this.firstName = const Value.absent(),
    this.lastName = const Value.absent(),
    this.email = const Value.absent(),
    this.synced = const Value.absent(),
    this.lastSyncedAt = const Value.absent(),
  });
  EmployeesCompanion.insert({
    this.personId = const Value.absent(),
    required String username,
    this.deleted = const Value.absent(),
    this.language = const Value.absent(),
    this.languageCode = const Value.absent(),
    required String firstName,
    required String lastName,
    required String email,
    this.synced = const Value.absent(),
    this.lastSyncedAt = const Value.absent(),
  }) : username = Value(username),
       firstName = Value(firstName),
       lastName = Value(lastName),
       email = Value(email);
  static Insertable<Employee> custom({
    Expression<int>? personId,
    Expression<String>? username,
    Expression<int>? deleted,
    Expression<String>? language,
    Expression<String>? languageCode,
    Expression<String>? firstName,
    Expression<String>? lastName,
    Expression<String>? email,
    Expression<bool>? synced,
    Expression<DateTime>? lastSyncedAt,
  }) {
    return RawValuesInsertable({
      if (personId != null) 'person_id': personId,
      if (username != null) 'username': username,
      if (deleted != null) 'deleted': deleted,
      if (language != null) 'language': language,
      if (languageCode != null) 'language_code': languageCode,
      if (firstName != null) 'first_name': firstName,
      if (lastName != null) 'last_name': lastName,
      if (email != null) 'email': email,
      if (synced != null) 'synced': synced,
      if (lastSyncedAt != null) 'last_synced_at': lastSyncedAt,
    });
  }

  EmployeesCompanion copyWith({
    Value<int>? personId,
    Value<String>? username,
    Value<int>? deleted,
    Value<String?>? language,
    Value<String?>? languageCode,
    Value<String>? firstName,
    Value<String>? lastName,
    Value<String>? email,
    Value<bool>? synced,
    Value<DateTime?>? lastSyncedAt,
  }) {
    return EmployeesCompanion(
      personId: personId ?? this.personId,
      username: username ?? this.username,
      deleted: deleted ?? this.deleted,
      language: language ?? this.language,
      languageCode: languageCode ?? this.languageCode,
      firstName: firstName ?? this.firstName,
      lastName: lastName ?? this.lastName,
      email: email ?? this.email,
      synced: synced ?? this.synced,
      lastSyncedAt: lastSyncedAt ?? this.lastSyncedAt,
    );
  }

  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    if (personId.present) {
      map['person_id'] = Variable<int>(personId.value);
    }
    if (username.present) {
      map['username'] = Variable<String>(username.value);
    }
    if (deleted.present) {
      map['deleted'] = Variable<int>(deleted.value);
    }
    if (language.present) {
      map['language'] = Variable<String>(language.value);
    }
    if (languageCode.present) {
      map['language_code'] = Variable<String>(languageCode.value);
    }
    if (firstName.present) {
      map['first_name'] = Variable<String>(firstName.value);
    }
    if (lastName.present) {
      map['last_name'] = Variable<String>(lastName.value);
    }
    if (email.present) {
      map['email'] = Variable<String>(email.value);
    }
    if (synced.present) {
      map['synced'] = Variable<bool>(synced.value);
    }
    if (lastSyncedAt.present) {
      map['last_synced_at'] = Variable<DateTime>(lastSyncedAt.value);
    }
    return map;
  }

  @override
  String toString() {
    return (StringBuffer('EmployeesCompanion(')
          ..write('personId: $personId, ')
          ..write('username: $username, ')
          ..write('deleted: $deleted, ')
          ..write('language: $language, ')
          ..write('languageCode: $languageCode, ')
          ..write('firstName: $firstName, ')
          ..write('lastName: $lastName, ')
          ..write('email: $email, ')
          ..write('synced: $synced, ')
          ..write('lastSyncedAt: $lastSyncedAt')
          ..write(')'))
        .toString();
  }
}

class $AppConfigTable extends AppConfig
    with TableInfo<$AppConfigTable, AppConfigData> {
  @override
  final GeneratedDatabase attachedDatabase;
  final String? _alias;
  $AppConfigTable(this.attachedDatabase, [this._alias]);
  static const VerificationMeta _configKeyMeta = const VerificationMeta(
    'configKey',
  );
  @override
  late final GeneratedColumn<String> configKey = GeneratedColumn<String>(
    'config_key',
    aliasedName,
    false,
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _configValueMeta = const VerificationMeta(
    'configValue',
  );
  @override
  late final GeneratedColumn<String> configValue = GeneratedColumn<String>(
    'config_value',
    aliasedName,
    false,
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _updatedAtMeta = const VerificationMeta(
    'updatedAt',
  );
  @override
  late final GeneratedColumn<DateTime> updatedAt = GeneratedColumn<DateTime>(
    'updated_at',
    aliasedName,
    false,
    type: DriftSqlType.dateTime,
    requiredDuringInsert: false,
    defaultValue: currentDateAndTime,
  );
  @override
  List<GeneratedColumn> get $columns => [configKey, configValue, updatedAt];
  @override
  String get aliasedName => _alias ?? actualTableName;
  @override
  String get actualTableName => $name;
  static const String $name = 'app_config';
  @override
  VerificationContext validateIntegrity(
    Insertable<AppConfigData> instance, {
    bool isInserting = false,
  }) {
    final context = VerificationContext();
    final data = instance.toColumns(true);
    if (data.containsKey('config_key')) {
      context.handle(
        _configKeyMeta,
        configKey.isAcceptableOrUnknown(data['config_key']!, _configKeyMeta),
      );
    } else if (isInserting) {
      context.missing(_configKeyMeta);
    }
    if (data.containsKey('config_value')) {
      context.handle(
        _configValueMeta,
        configValue.isAcceptableOrUnknown(
          data['config_value']!,
          _configValueMeta,
        ),
      );
    } else if (isInserting) {
      context.missing(_configValueMeta);
    }
    if (data.containsKey('updated_at')) {
      context.handle(
        _updatedAtMeta,
        updatedAt.isAcceptableOrUnknown(data['updated_at']!, _updatedAtMeta),
      );
    }
    return context;
  }

  @override
  Set<GeneratedColumn> get $primaryKey => {configKey};
  @override
  AppConfigData map(Map<String, dynamic> data, {String? tablePrefix}) {
    final effectivePrefix = tablePrefix != null ? '$tablePrefix.' : '';
    return AppConfigData(
      configKey: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}config_key'],
      )!,
      configValue: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}config_value'],
      )!,
      updatedAt: attachedDatabase.typeMapping.read(
        DriftSqlType.dateTime,
        data['${effectivePrefix}updated_at'],
      )!,
    );
  }

  @override
  $AppConfigTable createAlias(String alias) {
    return $AppConfigTable(attachedDatabase, alias);
  }
}

class AppConfigData extends DataClass implements Insertable<AppConfigData> {
  final String configKey;
  final String configValue;
  final DateTime updatedAt;
  const AppConfigData({
    required this.configKey,
    required this.configValue,
    required this.updatedAt,
  });
  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    map['config_key'] = Variable<String>(configKey);
    map['config_value'] = Variable<String>(configValue);
    map['updated_at'] = Variable<DateTime>(updatedAt);
    return map;
  }

  AppConfigCompanion toCompanion(bool nullToAbsent) {
    return AppConfigCompanion(
      configKey: Value(configKey),
      configValue: Value(configValue),
      updatedAt: Value(updatedAt),
    );
  }

  factory AppConfigData.fromJson(
    Map<String, dynamic> json, {
    ValueSerializer? serializer,
  }) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return AppConfigData(
      configKey: serializer.fromJson<String>(json['configKey']),
      configValue: serializer.fromJson<String>(json['configValue']),
      updatedAt: serializer.fromJson<DateTime>(json['updatedAt']),
    );
  }
  @override
  Map<String, dynamic> toJson({ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return <String, dynamic>{
      'configKey': serializer.toJson<String>(configKey),
      'configValue': serializer.toJson<String>(configValue),
      'updatedAt': serializer.toJson<DateTime>(updatedAt),
    };
  }

  AppConfigData copyWith({
    String? configKey,
    String? configValue,
    DateTime? updatedAt,
  }) => AppConfigData(
    configKey: configKey ?? this.configKey,
    configValue: configValue ?? this.configValue,
    updatedAt: updatedAt ?? this.updatedAt,
  );
  AppConfigData copyWithCompanion(AppConfigCompanion data) {
    return AppConfigData(
      configKey: data.configKey.present ? data.configKey.value : this.configKey,
      configValue: data.configValue.present
          ? data.configValue.value
          : this.configValue,
      updatedAt: data.updatedAt.present ? data.updatedAt.value : this.updatedAt,
    );
  }

  @override
  String toString() {
    return (StringBuffer('AppConfigData(')
          ..write('configKey: $configKey, ')
          ..write('configValue: $configValue, ')
          ..write('updatedAt: $updatedAt')
          ..write(')'))
        .toString();
  }

  @override
  int get hashCode => Object.hash(configKey, configValue, updatedAt);
  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      (other is AppConfigData &&
          other.configKey == this.configKey &&
          other.configValue == this.configValue &&
          other.updatedAt == this.updatedAt);
}

class AppConfigCompanion extends UpdateCompanion<AppConfigData> {
  final Value<String> configKey;
  final Value<String> configValue;
  final Value<DateTime> updatedAt;
  final Value<int> rowid;
  const AppConfigCompanion({
    this.configKey = const Value.absent(),
    this.configValue = const Value.absent(),
    this.updatedAt = const Value.absent(),
    this.rowid = const Value.absent(),
  });
  AppConfigCompanion.insert({
    required String configKey,
    required String configValue,
    this.updatedAt = const Value.absent(),
    this.rowid = const Value.absent(),
  }) : configKey = Value(configKey),
       configValue = Value(configValue);
  static Insertable<AppConfigData> custom({
    Expression<String>? configKey,
    Expression<String>? configValue,
    Expression<DateTime>? updatedAt,
    Expression<int>? rowid,
  }) {
    return RawValuesInsertable({
      if (configKey != null) 'config_key': configKey,
      if (configValue != null) 'config_value': configValue,
      if (updatedAt != null) 'updated_at': updatedAt,
      if (rowid != null) 'rowid': rowid,
    });
  }

  AppConfigCompanion copyWith({
    Value<String>? configKey,
    Value<String>? configValue,
    Value<DateTime>? updatedAt,
    Value<int>? rowid,
  }) {
    return AppConfigCompanion(
      configKey: configKey ?? this.configKey,
      configValue: configValue ?? this.configValue,
      updatedAt: updatedAt ?? this.updatedAt,
      rowid: rowid ?? this.rowid,
    );
  }

  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    if (configKey.present) {
      map['config_key'] = Variable<String>(configKey.value);
    }
    if (configValue.present) {
      map['config_value'] = Variable<String>(configValue.value);
    }
    if (updatedAt.present) {
      map['updated_at'] = Variable<DateTime>(updatedAt.value);
    }
    if (rowid.present) {
      map['rowid'] = Variable<int>(rowid.value);
    }
    return map;
  }

  @override
  String toString() {
    return (StringBuffer('AppConfigCompanion(')
          ..write('configKey: $configKey, ')
          ..write('configValue: $configValue, ')
          ..write('updatedAt: $updatedAt, ')
          ..write('rowid: $rowid')
          ..write(')'))
        .toString();
  }
}

class $ItemsTable extends Items with TableInfo<$ItemsTable, ItemEntity> {
  @override
  final GeneratedDatabase attachedDatabase;
  final String? _alias;
  $ItemsTable(this.attachedDatabase, [this._alias]);
  static const VerificationMeta _itemIdMeta = const VerificationMeta('itemId');
  @override
  late final GeneratedColumn<int> itemId = GeneratedColumn<int>(
    'item_id',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _nameMeta = const VerificationMeta('name');
  @override
  late final GeneratedColumn<String> name = GeneratedColumn<String>(
    'name',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(
      minTextLength: 1,
      maxTextLength: 255,
    ),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _categoryMeta = const VerificationMeta(
    'category',
  );
  @override
  late final GeneratedColumn<String> category = GeneratedColumn<String>(
    'category',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _supplierIdMeta = const VerificationMeta(
    'supplierId',
  );
  @override
  late final GeneratedColumn<int> supplierId = GeneratedColumn<int>(
    'supplier_id',
    aliasedName,
    true,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _itemNumberMeta = const VerificationMeta(
    'itemNumber',
  );
  @override
  late final GeneratedColumn<String> itemNumber = GeneratedColumn<String>(
    'item_number',
    aliasedName,
    true,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _descriptionMeta = const VerificationMeta(
    'description',
  );
  @override
  late final GeneratedColumn<String> description = GeneratedColumn<String>(
    'description',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _costPriceMeta = const VerificationMeta(
    'costPrice',
  );
  @override
  late final GeneratedColumn<double> costPrice = GeneratedColumn<double>(
    'cost_price',
    aliasedName,
    false,
    type: DriftSqlType.double,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _unitPriceMeta = const VerificationMeta(
    'unitPrice',
  );
  @override
  late final GeneratedColumn<double> unitPrice = GeneratedColumn<double>(
    'unit_price',
    aliasedName,
    false,
    type: DriftSqlType.double,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _reorderLevelMeta = const VerificationMeta(
    'reorderLevel',
  );
  @override
  late final GeneratedColumn<double> reorderLevel = GeneratedColumn<double>(
    'reorder_level',
    aliasedName,
    false,
    type: DriftSqlType.double,
    requiredDuringInsert: false,
    defaultValue: const Constant(0),
  );
  static const VerificationMeta _receivingQuantityMeta = const VerificationMeta(
    'receivingQuantity',
  );
  @override
  late final GeneratedColumn<double> receivingQuantity =
      GeneratedColumn<double>(
        'receiving_quantity',
        aliasedName,
        false,
        type: DriftSqlType.double,
        requiredDuringInsert: false,
        defaultValue: const Constant(1),
      );
  static const VerificationMeta _picFilenameMeta = const VerificationMeta(
    'picFilename',
  );
  @override
  late final GeneratedColumn<String> picFilename = GeneratedColumn<String>(
    'pic_filename',
    aliasedName,
    true,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _allowAltDescriptionMeta =
      const VerificationMeta('allowAltDescription');
  @override
  late final GeneratedColumn<bool> allowAltDescription = GeneratedColumn<bool>(
    'allow_alt_description',
    aliasedName,
    false,
    type: DriftSqlType.bool,
    requiredDuringInsert: false,
    defaultConstraints: GeneratedColumn.constraintIsAlways(
      'CHECK ("allow_alt_description" IN (0, 1))',
    ),
    defaultValue: const Constant(false),
  );
  static const VerificationMeta _isSerializedMeta = const VerificationMeta(
    'isSerialized',
  );
  @override
  late final GeneratedColumn<bool> isSerialized = GeneratedColumn<bool>(
    'is_serialized',
    aliasedName,
    false,
    type: DriftSqlType.bool,
    requiredDuringInsert: false,
    defaultConstraints: GeneratedColumn.constraintIsAlways(
      'CHECK ("is_serialized" IN (0, 1))',
    ),
    defaultValue: const Constant(false),
  );
  static const VerificationMeta _stockTypeMeta = const VerificationMeta(
    'stockType',
  );
  @override
  late final GeneratedColumn<int> stockType = GeneratedColumn<int>(
    'stock_type',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
    defaultValue: const Constant(0),
  );
  static const VerificationMeta _itemTypeMeta = const VerificationMeta(
    'itemType',
  );
  @override
  late final GeneratedColumn<int> itemType = GeneratedColumn<int>(
    'item_type',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
    defaultValue: const Constant(0),
  );
  static const VerificationMeta _deletedMeta = const VerificationMeta(
    'deleted',
  );
  @override
  late final GeneratedColumn<bool> deleted = GeneratedColumn<bool>(
    'deleted',
    aliasedName,
    false,
    type: DriftSqlType.bool,
    requiredDuringInsert: false,
    defaultConstraints: GeneratedColumn.constraintIsAlways(
      'CHECK ("deleted" IN (0, 1))',
    ),
    defaultValue: const Constant(false),
  );
  static const VerificationMeta _allowBookingMeta = const VerificationMeta(
    'allowBooking',
  );
  @override
  late final GeneratedColumn<bool> allowBooking = GeneratedColumn<bool>(
    'allow_booking',
    aliasedName,
    false,
    type: DriftSqlType.bool,
    requiredDuringInsert: false,
    defaultConstraints: GeneratedColumn.constraintIsAlways(
      'CHECK ("allow_booking" IN (0, 1))',
    ),
    defaultValue: const Constant(false),
  );
  static const VerificationMeta _bookingSlotDurationMeta =
      const VerificationMeta('bookingSlotDuration');
  @override
  late final GeneratedColumn<int> bookingSlotDuration = GeneratedColumn<int>(
    'booking_slot_duration',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
    defaultValue: const Constant(30),
  );
  static const VerificationMeta _maxCapacityPerSlotMeta =
      const VerificationMeta('maxCapacityPerSlot');
  @override
  late final GeneratedColumn<int> maxCapacityPerSlot = GeneratedColumn<int>(
    'max_capacity_per_slot',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
    defaultValue: const Constant(1),
  );
  static const VerificationMeta _taxCategoryIdMeta = const VerificationMeta(
    'taxCategoryId',
  );
  @override
  late final GeneratedColumn<int> taxCategoryId = GeneratedColumn<int>(
    'tax_category_id',
    aliasedName,
    true,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _qtyPerPackMeta = const VerificationMeta(
    'qtyPerPack',
  );
  @override
  late final GeneratedColumn<double> qtyPerPack = GeneratedColumn<double>(
    'qty_per_pack',
    aliasedName,
    false,
    type: DriftSqlType.double,
    requiredDuringInsert: false,
    defaultValue: const Constant(1),
  );
  static const VerificationMeta _packNameMeta = const VerificationMeta(
    'packName',
  );
  @override
  late final GeneratedColumn<String> packName = GeneratedColumn<String>(
    'pack_name',
    aliasedName,
    true,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 8),
    type: DriftSqlType.string,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _lowSellItemIdMeta = const VerificationMeta(
    'lowSellItemId',
  );
  @override
  late final GeneratedColumn<int> lowSellItemId = GeneratedColumn<int>(
    'low_sell_item_id',
    aliasedName,
    true,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _hsnCodeMeta = const VerificationMeta(
    'hsnCode',
  );
  @override
  late final GeneratedColumn<String> hsnCode = GeneratedColumn<String>(
    'hsn_code',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 32),
    type: DriftSqlType.string,
    requiredDuringInsert: false,
    defaultValue: const Constant(''),
  );
  static const VerificationMeta _lastSyncedAtMeta = const VerificationMeta(
    'lastSyncedAt',
  );
  @override
  late final GeneratedColumn<DateTime> lastSyncedAt = GeneratedColumn<DateTime>(
    'last_synced_at',
    aliasedName,
    true,
    type: DriftSqlType.dateTime,
    requiredDuringInsert: false,
  );
  @override
  List<GeneratedColumn> get $columns => [
    itemId,
    name,
    category,
    supplierId,
    itemNumber,
    description,
    costPrice,
    unitPrice,
    reorderLevel,
    receivingQuantity,
    picFilename,
    allowAltDescription,
    isSerialized,
    stockType,
    itemType,
    deleted,
    allowBooking,
    bookingSlotDuration,
    maxCapacityPerSlot,
    taxCategoryId,
    qtyPerPack,
    packName,
    lowSellItemId,
    hsnCode,
    lastSyncedAt,
  ];
  @override
  String get aliasedName => _alias ?? actualTableName;
  @override
  String get actualTableName => $name;
  static const String $name = 'items';
  @override
  VerificationContext validateIntegrity(
    Insertable<ItemEntity> instance, {
    bool isInserting = false,
  }) {
    final context = VerificationContext();
    final data = instance.toColumns(true);
    if (data.containsKey('item_id')) {
      context.handle(
        _itemIdMeta,
        itemId.isAcceptableOrUnknown(data['item_id']!, _itemIdMeta),
      );
    }
    if (data.containsKey('name')) {
      context.handle(
        _nameMeta,
        name.isAcceptableOrUnknown(data['name']!, _nameMeta),
      );
    } else if (isInserting) {
      context.missing(_nameMeta);
    }
    if (data.containsKey('category')) {
      context.handle(
        _categoryMeta,
        category.isAcceptableOrUnknown(data['category']!, _categoryMeta),
      );
    } else if (isInserting) {
      context.missing(_categoryMeta);
    }
    if (data.containsKey('supplier_id')) {
      context.handle(
        _supplierIdMeta,
        supplierId.isAcceptableOrUnknown(data['supplier_id']!, _supplierIdMeta),
      );
    }
    if (data.containsKey('item_number')) {
      context.handle(
        _itemNumberMeta,
        itemNumber.isAcceptableOrUnknown(data['item_number']!, _itemNumberMeta),
      );
    }
    if (data.containsKey('description')) {
      context.handle(
        _descriptionMeta,
        description.isAcceptableOrUnknown(
          data['description']!,
          _descriptionMeta,
        ),
      );
    } else if (isInserting) {
      context.missing(_descriptionMeta);
    }
    if (data.containsKey('cost_price')) {
      context.handle(
        _costPriceMeta,
        costPrice.isAcceptableOrUnknown(data['cost_price']!, _costPriceMeta),
      );
    } else if (isInserting) {
      context.missing(_costPriceMeta);
    }
    if (data.containsKey('unit_price')) {
      context.handle(
        _unitPriceMeta,
        unitPrice.isAcceptableOrUnknown(data['unit_price']!, _unitPriceMeta),
      );
    } else if (isInserting) {
      context.missing(_unitPriceMeta);
    }
    if (data.containsKey('reorder_level')) {
      context.handle(
        _reorderLevelMeta,
        reorderLevel.isAcceptableOrUnknown(
          data['reorder_level']!,
          _reorderLevelMeta,
        ),
      );
    }
    if (data.containsKey('receiving_quantity')) {
      context.handle(
        _receivingQuantityMeta,
        receivingQuantity.isAcceptableOrUnknown(
          data['receiving_quantity']!,
          _receivingQuantityMeta,
        ),
      );
    }
    if (data.containsKey('pic_filename')) {
      context.handle(
        _picFilenameMeta,
        picFilename.isAcceptableOrUnknown(
          data['pic_filename']!,
          _picFilenameMeta,
        ),
      );
    }
    if (data.containsKey('allow_alt_description')) {
      context.handle(
        _allowAltDescriptionMeta,
        allowAltDescription.isAcceptableOrUnknown(
          data['allow_alt_description']!,
          _allowAltDescriptionMeta,
        ),
      );
    }
    if (data.containsKey('is_serialized')) {
      context.handle(
        _isSerializedMeta,
        isSerialized.isAcceptableOrUnknown(
          data['is_serialized']!,
          _isSerializedMeta,
        ),
      );
    }
    if (data.containsKey('stock_type')) {
      context.handle(
        _stockTypeMeta,
        stockType.isAcceptableOrUnknown(data['stock_type']!, _stockTypeMeta),
      );
    }
    if (data.containsKey('item_type')) {
      context.handle(
        _itemTypeMeta,
        itemType.isAcceptableOrUnknown(data['item_type']!, _itemTypeMeta),
      );
    }
    if (data.containsKey('deleted')) {
      context.handle(
        _deletedMeta,
        deleted.isAcceptableOrUnknown(data['deleted']!, _deletedMeta),
      );
    }
    if (data.containsKey('allow_booking')) {
      context.handle(
        _allowBookingMeta,
        allowBooking.isAcceptableOrUnknown(
          data['allow_booking']!,
          _allowBookingMeta,
        ),
      );
    }
    if (data.containsKey('booking_slot_duration')) {
      context.handle(
        _bookingSlotDurationMeta,
        bookingSlotDuration.isAcceptableOrUnknown(
          data['booking_slot_duration']!,
          _bookingSlotDurationMeta,
        ),
      );
    }
    if (data.containsKey('max_capacity_per_slot')) {
      context.handle(
        _maxCapacityPerSlotMeta,
        maxCapacityPerSlot.isAcceptableOrUnknown(
          data['max_capacity_per_slot']!,
          _maxCapacityPerSlotMeta,
        ),
      );
    }
    if (data.containsKey('tax_category_id')) {
      context.handle(
        _taxCategoryIdMeta,
        taxCategoryId.isAcceptableOrUnknown(
          data['tax_category_id']!,
          _taxCategoryIdMeta,
        ),
      );
    }
    if (data.containsKey('qty_per_pack')) {
      context.handle(
        _qtyPerPackMeta,
        qtyPerPack.isAcceptableOrUnknown(
          data['qty_per_pack']!,
          _qtyPerPackMeta,
        ),
      );
    }
    if (data.containsKey('pack_name')) {
      context.handle(
        _packNameMeta,
        packName.isAcceptableOrUnknown(data['pack_name']!, _packNameMeta),
      );
    }
    if (data.containsKey('low_sell_item_id')) {
      context.handle(
        _lowSellItemIdMeta,
        lowSellItemId.isAcceptableOrUnknown(
          data['low_sell_item_id']!,
          _lowSellItemIdMeta,
        ),
      );
    }
    if (data.containsKey('hsn_code')) {
      context.handle(
        _hsnCodeMeta,
        hsnCode.isAcceptableOrUnknown(data['hsn_code']!, _hsnCodeMeta),
      );
    }
    if (data.containsKey('last_synced_at')) {
      context.handle(
        _lastSyncedAtMeta,
        lastSyncedAt.isAcceptableOrUnknown(
          data['last_synced_at']!,
          _lastSyncedAtMeta,
        ),
      );
    }
    return context;
  }

  @override
  Set<GeneratedColumn> get $primaryKey => {itemId};
  @override
  ItemEntity map(Map<String, dynamic> data, {String? tablePrefix}) {
    final effectivePrefix = tablePrefix != null ? '$tablePrefix.' : '';
    return ItemEntity(
      itemId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}item_id'],
      )!,
      name: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}name'],
      )!,
      category: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}category'],
      )!,
      supplierId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}supplier_id'],
      ),
      itemNumber: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}item_number'],
      ),
      description: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}description'],
      )!,
      costPrice: attachedDatabase.typeMapping.read(
        DriftSqlType.double,
        data['${effectivePrefix}cost_price'],
      )!,
      unitPrice: attachedDatabase.typeMapping.read(
        DriftSqlType.double,
        data['${effectivePrefix}unit_price'],
      )!,
      reorderLevel: attachedDatabase.typeMapping.read(
        DriftSqlType.double,
        data['${effectivePrefix}reorder_level'],
      )!,
      receivingQuantity: attachedDatabase.typeMapping.read(
        DriftSqlType.double,
        data['${effectivePrefix}receiving_quantity'],
      )!,
      picFilename: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}pic_filename'],
      ),
      allowAltDescription: attachedDatabase.typeMapping.read(
        DriftSqlType.bool,
        data['${effectivePrefix}allow_alt_description'],
      )!,
      isSerialized: attachedDatabase.typeMapping.read(
        DriftSqlType.bool,
        data['${effectivePrefix}is_serialized'],
      )!,
      stockType: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}stock_type'],
      )!,
      itemType: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}item_type'],
      )!,
      deleted: attachedDatabase.typeMapping.read(
        DriftSqlType.bool,
        data['${effectivePrefix}deleted'],
      )!,
      allowBooking: attachedDatabase.typeMapping.read(
        DriftSqlType.bool,
        data['${effectivePrefix}allow_booking'],
      )!,
      bookingSlotDuration: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}booking_slot_duration'],
      )!,
      maxCapacityPerSlot: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}max_capacity_per_slot'],
      )!,
      taxCategoryId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}tax_category_id'],
      ),
      qtyPerPack: attachedDatabase.typeMapping.read(
        DriftSqlType.double,
        data['${effectivePrefix}qty_per_pack'],
      )!,
      packName: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}pack_name'],
      ),
      lowSellItemId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}low_sell_item_id'],
      ),
      hsnCode: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}hsn_code'],
      )!,
      lastSyncedAt: attachedDatabase.typeMapping.read(
        DriftSqlType.dateTime,
        data['${effectivePrefix}last_synced_at'],
      ),
    );
  }

  @override
  $ItemsTable createAlias(String alias) {
    return $ItemsTable(attachedDatabase, alias);
  }
}

class ItemEntity extends DataClass implements Insertable<ItemEntity> {
  final int itemId;
  final String name;
  final String category;
  final int? supplierId;
  final String? itemNumber;
  final String description;
  final double costPrice;
  final double unitPrice;
  final double reorderLevel;
  final double receivingQuantity;
  final String? picFilename;
  final bool allowAltDescription;
  final bool isSerialized;
  final int stockType;
  final int itemType;
  final bool deleted;
  final bool allowBooking;
  final int bookingSlotDuration;
  final int maxCapacityPerSlot;
  final int? taxCategoryId;
  final double qtyPerPack;
  final String? packName;
  final int? lowSellItemId;
  final String hsnCode;
  final DateTime? lastSyncedAt;
  const ItemEntity({
    required this.itemId,
    required this.name,
    required this.category,
    this.supplierId,
    this.itemNumber,
    required this.description,
    required this.costPrice,
    required this.unitPrice,
    required this.reorderLevel,
    required this.receivingQuantity,
    this.picFilename,
    required this.allowAltDescription,
    required this.isSerialized,
    required this.stockType,
    required this.itemType,
    required this.deleted,
    required this.allowBooking,
    required this.bookingSlotDuration,
    required this.maxCapacityPerSlot,
    this.taxCategoryId,
    required this.qtyPerPack,
    this.packName,
    this.lowSellItemId,
    required this.hsnCode,
    this.lastSyncedAt,
  });
  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    map['item_id'] = Variable<int>(itemId);
    map['name'] = Variable<String>(name);
    map['category'] = Variable<String>(category);
    if (!nullToAbsent || supplierId != null) {
      map['supplier_id'] = Variable<int>(supplierId);
    }
    if (!nullToAbsent || itemNumber != null) {
      map['item_number'] = Variable<String>(itemNumber);
    }
    map['description'] = Variable<String>(description);
    map['cost_price'] = Variable<double>(costPrice);
    map['unit_price'] = Variable<double>(unitPrice);
    map['reorder_level'] = Variable<double>(reorderLevel);
    map['receiving_quantity'] = Variable<double>(receivingQuantity);
    if (!nullToAbsent || picFilename != null) {
      map['pic_filename'] = Variable<String>(picFilename);
    }
    map['allow_alt_description'] = Variable<bool>(allowAltDescription);
    map['is_serialized'] = Variable<bool>(isSerialized);
    map['stock_type'] = Variable<int>(stockType);
    map['item_type'] = Variable<int>(itemType);
    map['deleted'] = Variable<bool>(deleted);
    map['allow_booking'] = Variable<bool>(allowBooking);
    map['booking_slot_duration'] = Variable<int>(bookingSlotDuration);
    map['max_capacity_per_slot'] = Variable<int>(maxCapacityPerSlot);
    if (!nullToAbsent || taxCategoryId != null) {
      map['tax_category_id'] = Variable<int>(taxCategoryId);
    }
    map['qty_per_pack'] = Variable<double>(qtyPerPack);
    if (!nullToAbsent || packName != null) {
      map['pack_name'] = Variable<String>(packName);
    }
    if (!nullToAbsent || lowSellItemId != null) {
      map['low_sell_item_id'] = Variable<int>(lowSellItemId);
    }
    map['hsn_code'] = Variable<String>(hsnCode);
    if (!nullToAbsent || lastSyncedAt != null) {
      map['last_synced_at'] = Variable<DateTime>(lastSyncedAt);
    }
    return map;
  }

  ItemsCompanion toCompanion(bool nullToAbsent) {
    return ItemsCompanion(
      itemId: Value(itemId),
      name: Value(name),
      category: Value(category),
      supplierId: supplierId == null && nullToAbsent
          ? const Value.absent()
          : Value(supplierId),
      itemNumber: itemNumber == null && nullToAbsent
          ? const Value.absent()
          : Value(itemNumber),
      description: Value(description),
      costPrice: Value(costPrice),
      unitPrice: Value(unitPrice),
      reorderLevel: Value(reorderLevel),
      receivingQuantity: Value(receivingQuantity),
      picFilename: picFilename == null && nullToAbsent
          ? const Value.absent()
          : Value(picFilename),
      allowAltDescription: Value(allowAltDescription),
      isSerialized: Value(isSerialized),
      stockType: Value(stockType),
      itemType: Value(itemType),
      deleted: Value(deleted),
      allowBooking: Value(allowBooking),
      bookingSlotDuration: Value(bookingSlotDuration),
      maxCapacityPerSlot: Value(maxCapacityPerSlot),
      taxCategoryId: taxCategoryId == null && nullToAbsent
          ? const Value.absent()
          : Value(taxCategoryId),
      qtyPerPack: Value(qtyPerPack),
      packName: packName == null && nullToAbsent
          ? const Value.absent()
          : Value(packName),
      lowSellItemId: lowSellItemId == null && nullToAbsent
          ? const Value.absent()
          : Value(lowSellItemId),
      hsnCode: Value(hsnCode),
      lastSyncedAt: lastSyncedAt == null && nullToAbsent
          ? const Value.absent()
          : Value(lastSyncedAt),
    );
  }

  factory ItemEntity.fromJson(
    Map<String, dynamic> json, {
    ValueSerializer? serializer,
  }) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return ItemEntity(
      itemId: serializer.fromJson<int>(json['itemId']),
      name: serializer.fromJson<String>(json['name']),
      category: serializer.fromJson<String>(json['category']),
      supplierId: serializer.fromJson<int?>(json['supplierId']),
      itemNumber: serializer.fromJson<String?>(json['itemNumber']),
      description: serializer.fromJson<String>(json['description']),
      costPrice: serializer.fromJson<double>(json['costPrice']),
      unitPrice: serializer.fromJson<double>(json['unitPrice']),
      reorderLevel: serializer.fromJson<double>(json['reorderLevel']),
      receivingQuantity: serializer.fromJson<double>(json['receivingQuantity']),
      picFilename: serializer.fromJson<String?>(json['picFilename']),
      allowAltDescription: serializer.fromJson<bool>(
        json['allowAltDescription'],
      ),
      isSerialized: serializer.fromJson<bool>(json['isSerialized']),
      stockType: serializer.fromJson<int>(json['stockType']),
      itemType: serializer.fromJson<int>(json['itemType']),
      deleted: serializer.fromJson<bool>(json['deleted']),
      allowBooking: serializer.fromJson<bool>(json['allowBooking']),
      bookingSlotDuration: serializer.fromJson<int>(
        json['bookingSlotDuration'],
      ),
      maxCapacityPerSlot: serializer.fromJson<int>(json['maxCapacityPerSlot']),
      taxCategoryId: serializer.fromJson<int?>(json['taxCategoryId']),
      qtyPerPack: serializer.fromJson<double>(json['qtyPerPack']),
      packName: serializer.fromJson<String?>(json['packName']),
      lowSellItemId: serializer.fromJson<int?>(json['lowSellItemId']),
      hsnCode: serializer.fromJson<String>(json['hsnCode']),
      lastSyncedAt: serializer.fromJson<DateTime?>(json['lastSyncedAt']),
    );
  }
  @override
  Map<String, dynamic> toJson({ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return <String, dynamic>{
      'itemId': serializer.toJson<int>(itemId),
      'name': serializer.toJson<String>(name),
      'category': serializer.toJson<String>(category),
      'supplierId': serializer.toJson<int?>(supplierId),
      'itemNumber': serializer.toJson<String?>(itemNumber),
      'description': serializer.toJson<String>(description),
      'costPrice': serializer.toJson<double>(costPrice),
      'unitPrice': serializer.toJson<double>(unitPrice),
      'reorderLevel': serializer.toJson<double>(reorderLevel),
      'receivingQuantity': serializer.toJson<double>(receivingQuantity),
      'picFilename': serializer.toJson<String?>(picFilename),
      'allowAltDescription': serializer.toJson<bool>(allowAltDescription),
      'isSerialized': serializer.toJson<bool>(isSerialized),
      'stockType': serializer.toJson<int>(stockType),
      'itemType': serializer.toJson<int>(itemType),
      'deleted': serializer.toJson<bool>(deleted),
      'allowBooking': serializer.toJson<bool>(allowBooking),
      'bookingSlotDuration': serializer.toJson<int>(bookingSlotDuration),
      'maxCapacityPerSlot': serializer.toJson<int>(maxCapacityPerSlot),
      'taxCategoryId': serializer.toJson<int?>(taxCategoryId),
      'qtyPerPack': serializer.toJson<double>(qtyPerPack),
      'packName': serializer.toJson<String?>(packName),
      'lowSellItemId': serializer.toJson<int?>(lowSellItemId),
      'hsnCode': serializer.toJson<String>(hsnCode),
      'lastSyncedAt': serializer.toJson<DateTime?>(lastSyncedAt),
    };
  }

  ItemEntity copyWith({
    int? itemId,
    String? name,
    String? category,
    Value<int?> supplierId = const Value.absent(),
    Value<String?> itemNumber = const Value.absent(),
    String? description,
    double? costPrice,
    double? unitPrice,
    double? reorderLevel,
    double? receivingQuantity,
    Value<String?> picFilename = const Value.absent(),
    bool? allowAltDescription,
    bool? isSerialized,
    int? stockType,
    int? itemType,
    bool? deleted,
    bool? allowBooking,
    int? bookingSlotDuration,
    int? maxCapacityPerSlot,
    Value<int?> taxCategoryId = const Value.absent(),
    double? qtyPerPack,
    Value<String?> packName = const Value.absent(),
    Value<int?> lowSellItemId = const Value.absent(),
    String? hsnCode,
    Value<DateTime?> lastSyncedAt = const Value.absent(),
  }) => ItemEntity(
    itemId: itemId ?? this.itemId,
    name: name ?? this.name,
    category: category ?? this.category,
    supplierId: supplierId.present ? supplierId.value : this.supplierId,
    itemNumber: itemNumber.present ? itemNumber.value : this.itemNumber,
    description: description ?? this.description,
    costPrice: costPrice ?? this.costPrice,
    unitPrice: unitPrice ?? this.unitPrice,
    reorderLevel: reorderLevel ?? this.reorderLevel,
    receivingQuantity: receivingQuantity ?? this.receivingQuantity,
    picFilename: picFilename.present ? picFilename.value : this.picFilename,
    allowAltDescription: allowAltDescription ?? this.allowAltDescription,
    isSerialized: isSerialized ?? this.isSerialized,
    stockType: stockType ?? this.stockType,
    itemType: itemType ?? this.itemType,
    deleted: deleted ?? this.deleted,
    allowBooking: allowBooking ?? this.allowBooking,
    bookingSlotDuration: bookingSlotDuration ?? this.bookingSlotDuration,
    maxCapacityPerSlot: maxCapacityPerSlot ?? this.maxCapacityPerSlot,
    taxCategoryId: taxCategoryId.present
        ? taxCategoryId.value
        : this.taxCategoryId,
    qtyPerPack: qtyPerPack ?? this.qtyPerPack,
    packName: packName.present ? packName.value : this.packName,
    lowSellItemId: lowSellItemId.present
        ? lowSellItemId.value
        : this.lowSellItemId,
    hsnCode: hsnCode ?? this.hsnCode,
    lastSyncedAt: lastSyncedAt.present ? lastSyncedAt.value : this.lastSyncedAt,
  );
  ItemEntity copyWithCompanion(ItemsCompanion data) {
    return ItemEntity(
      itemId: data.itemId.present ? data.itemId.value : this.itemId,
      name: data.name.present ? data.name.value : this.name,
      category: data.category.present ? data.category.value : this.category,
      supplierId: data.supplierId.present
          ? data.supplierId.value
          : this.supplierId,
      itemNumber: data.itemNumber.present
          ? data.itemNumber.value
          : this.itemNumber,
      description: data.description.present
          ? data.description.value
          : this.description,
      costPrice: data.costPrice.present ? data.costPrice.value : this.costPrice,
      unitPrice: data.unitPrice.present ? data.unitPrice.value : this.unitPrice,
      reorderLevel: data.reorderLevel.present
          ? data.reorderLevel.value
          : this.reorderLevel,
      receivingQuantity: data.receivingQuantity.present
          ? data.receivingQuantity.value
          : this.receivingQuantity,
      picFilename: data.picFilename.present
          ? data.picFilename.value
          : this.picFilename,
      allowAltDescription: data.allowAltDescription.present
          ? data.allowAltDescription.value
          : this.allowAltDescription,
      isSerialized: data.isSerialized.present
          ? data.isSerialized.value
          : this.isSerialized,
      stockType: data.stockType.present ? data.stockType.value : this.stockType,
      itemType: data.itemType.present ? data.itemType.value : this.itemType,
      deleted: data.deleted.present ? data.deleted.value : this.deleted,
      allowBooking: data.allowBooking.present
          ? data.allowBooking.value
          : this.allowBooking,
      bookingSlotDuration: data.bookingSlotDuration.present
          ? data.bookingSlotDuration.value
          : this.bookingSlotDuration,
      maxCapacityPerSlot: data.maxCapacityPerSlot.present
          ? data.maxCapacityPerSlot.value
          : this.maxCapacityPerSlot,
      taxCategoryId: data.taxCategoryId.present
          ? data.taxCategoryId.value
          : this.taxCategoryId,
      qtyPerPack: data.qtyPerPack.present
          ? data.qtyPerPack.value
          : this.qtyPerPack,
      packName: data.packName.present ? data.packName.value : this.packName,
      lowSellItemId: data.lowSellItemId.present
          ? data.lowSellItemId.value
          : this.lowSellItemId,
      hsnCode: data.hsnCode.present ? data.hsnCode.value : this.hsnCode,
      lastSyncedAt: data.lastSyncedAt.present
          ? data.lastSyncedAt.value
          : this.lastSyncedAt,
    );
  }

  @override
  String toString() {
    return (StringBuffer('ItemEntity(')
          ..write('itemId: $itemId, ')
          ..write('name: $name, ')
          ..write('category: $category, ')
          ..write('supplierId: $supplierId, ')
          ..write('itemNumber: $itemNumber, ')
          ..write('description: $description, ')
          ..write('costPrice: $costPrice, ')
          ..write('unitPrice: $unitPrice, ')
          ..write('reorderLevel: $reorderLevel, ')
          ..write('receivingQuantity: $receivingQuantity, ')
          ..write('picFilename: $picFilename, ')
          ..write('allowAltDescription: $allowAltDescription, ')
          ..write('isSerialized: $isSerialized, ')
          ..write('stockType: $stockType, ')
          ..write('itemType: $itemType, ')
          ..write('deleted: $deleted, ')
          ..write('allowBooking: $allowBooking, ')
          ..write('bookingSlotDuration: $bookingSlotDuration, ')
          ..write('maxCapacityPerSlot: $maxCapacityPerSlot, ')
          ..write('taxCategoryId: $taxCategoryId, ')
          ..write('qtyPerPack: $qtyPerPack, ')
          ..write('packName: $packName, ')
          ..write('lowSellItemId: $lowSellItemId, ')
          ..write('hsnCode: $hsnCode, ')
          ..write('lastSyncedAt: $lastSyncedAt')
          ..write(')'))
        .toString();
  }

  @override
  int get hashCode => Object.hashAll([
    itemId,
    name,
    category,
    supplierId,
    itemNumber,
    description,
    costPrice,
    unitPrice,
    reorderLevel,
    receivingQuantity,
    picFilename,
    allowAltDescription,
    isSerialized,
    stockType,
    itemType,
    deleted,
    allowBooking,
    bookingSlotDuration,
    maxCapacityPerSlot,
    taxCategoryId,
    qtyPerPack,
    packName,
    lowSellItemId,
    hsnCode,
    lastSyncedAt,
  ]);
  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      (other is ItemEntity &&
          other.itemId == this.itemId &&
          other.name == this.name &&
          other.category == this.category &&
          other.supplierId == this.supplierId &&
          other.itemNumber == this.itemNumber &&
          other.description == this.description &&
          other.costPrice == this.costPrice &&
          other.unitPrice == this.unitPrice &&
          other.reorderLevel == this.reorderLevel &&
          other.receivingQuantity == this.receivingQuantity &&
          other.picFilename == this.picFilename &&
          other.allowAltDescription == this.allowAltDescription &&
          other.isSerialized == this.isSerialized &&
          other.stockType == this.stockType &&
          other.itemType == this.itemType &&
          other.deleted == this.deleted &&
          other.allowBooking == this.allowBooking &&
          other.bookingSlotDuration == this.bookingSlotDuration &&
          other.maxCapacityPerSlot == this.maxCapacityPerSlot &&
          other.taxCategoryId == this.taxCategoryId &&
          other.qtyPerPack == this.qtyPerPack &&
          other.packName == this.packName &&
          other.lowSellItemId == this.lowSellItemId &&
          other.hsnCode == this.hsnCode &&
          other.lastSyncedAt == this.lastSyncedAt);
}

class ItemsCompanion extends UpdateCompanion<ItemEntity> {
  final Value<int> itemId;
  final Value<String> name;
  final Value<String> category;
  final Value<int?> supplierId;
  final Value<String?> itemNumber;
  final Value<String> description;
  final Value<double> costPrice;
  final Value<double> unitPrice;
  final Value<double> reorderLevel;
  final Value<double> receivingQuantity;
  final Value<String?> picFilename;
  final Value<bool> allowAltDescription;
  final Value<bool> isSerialized;
  final Value<int> stockType;
  final Value<int> itemType;
  final Value<bool> deleted;
  final Value<bool> allowBooking;
  final Value<int> bookingSlotDuration;
  final Value<int> maxCapacityPerSlot;
  final Value<int?> taxCategoryId;
  final Value<double> qtyPerPack;
  final Value<String?> packName;
  final Value<int?> lowSellItemId;
  final Value<String> hsnCode;
  final Value<DateTime?> lastSyncedAt;
  const ItemsCompanion({
    this.itemId = const Value.absent(),
    this.name = const Value.absent(),
    this.category = const Value.absent(),
    this.supplierId = const Value.absent(),
    this.itemNumber = const Value.absent(),
    this.description = const Value.absent(),
    this.costPrice = const Value.absent(),
    this.unitPrice = const Value.absent(),
    this.reorderLevel = const Value.absent(),
    this.receivingQuantity = const Value.absent(),
    this.picFilename = const Value.absent(),
    this.allowAltDescription = const Value.absent(),
    this.isSerialized = const Value.absent(),
    this.stockType = const Value.absent(),
    this.itemType = const Value.absent(),
    this.deleted = const Value.absent(),
    this.allowBooking = const Value.absent(),
    this.bookingSlotDuration = const Value.absent(),
    this.maxCapacityPerSlot = const Value.absent(),
    this.taxCategoryId = const Value.absent(),
    this.qtyPerPack = const Value.absent(),
    this.packName = const Value.absent(),
    this.lowSellItemId = const Value.absent(),
    this.hsnCode = const Value.absent(),
    this.lastSyncedAt = const Value.absent(),
  });
  ItemsCompanion.insert({
    this.itemId = const Value.absent(),
    required String name,
    required String category,
    this.supplierId = const Value.absent(),
    this.itemNumber = const Value.absent(),
    required String description,
    required double costPrice,
    required double unitPrice,
    this.reorderLevel = const Value.absent(),
    this.receivingQuantity = const Value.absent(),
    this.picFilename = const Value.absent(),
    this.allowAltDescription = const Value.absent(),
    this.isSerialized = const Value.absent(),
    this.stockType = const Value.absent(),
    this.itemType = const Value.absent(),
    this.deleted = const Value.absent(),
    this.allowBooking = const Value.absent(),
    this.bookingSlotDuration = const Value.absent(),
    this.maxCapacityPerSlot = const Value.absent(),
    this.taxCategoryId = const Value.absent(),
    this.qtyPerPack = const Value.absent(),
    this.packName = const Value.absent(),
    this.lowSellItemId = const Value.absent(),
    this.hsnCode = const Value.absent(),
    this.lastSyncedAt = const Value.absent(),
  }) : name = Value(name),
       category = Value(category),
       description = Value(description),
       costPrice = Value(costPrice),
       unitPrice = Value(unitPrice);
  static Insertable<ItemEntity> custom({
    Expression<int>? itemId,
    Expression<String>? name,
    Expression<String>? category,
    Expression<int>? supplierId,
    Expression<String>? itemNumber,
    Expression<String>? description,
    Expression<double>? costPrice,
    Expression<double>? unitPrice,
    Expression<double>? reorderLevel,
    Expression<double>? receivingQuantity,
    Expression<String>? picFilename,
    Expression<bool>? allowAltDescription,
    Expression<bool>? isSerialized,
    Expression<int>? stockType,
    Expression<int>? itemType,
    Expression<bool>? deleted,
    Expression<bool>? allowBooking,
    Expression<int>? bookingSlotDuration,
    Expression<int>? maxCapacityPerSlot,
    Expression<int>? taxCategoryId,
    Expression<double>? qtyPerPack,
    Expression<String>? packName,
    Expression<int>? lowSellItemId,
    Expression<String>? hsnCode,
    Expression<DateTime>? lastSyncedAt,
  }) {
    return RawValuesInsertable({
      if (itemId != null) 'item_id': itemId,
      if (name != null) 'name': name,
      if (category != null) 'category': category,
      if (supplierId != null) 'supplier_id': supplierId,
      if (itemNumber != null) 'item_number': itemNumber,
      if (description != null) 'description': description,
      if (costPrice != null) 'cost_price': costPrice,
      if (unitPrice != null) 'unit_price': unitPrice,
      if (reorderLevel != null) 'reorder_level': reorderLevel,
      if (receivingQuantity != null) 'receiving_quantity': receivingQuantity,
      if (picFilename != null) 'pic_filename': picFilename,
      if (allowAltDescription != null)
        'allow_alt_description': allowAltDescription,
      if (isSerialized != null) 'is_serialized': isSerialized,
      if (stockType != null) 'stock_type': stockType,
      if (itemType != null) 'item_type': itemType,
      if (deleted != null) 'deleted': deleted,
      if (allowBooking != null) 'allow_booking': allowBooking,
      if (bookingSlotDuration != null)
        'booking_slot_duration': bookingSlotDuration,
      if (maxCapacityPerSlot != null)
        'max_capacity_per_slot': maxCapacityPerSlot,
      if (taxCategoryId != null) 'tax_category_id': taxCategoryId,
      if (qtyPerPack != null) 'qty_per_pack': qtyPerPack,
      if (packName != null) 'pack_name': packName,
      if (lowSellItemId != null) 'low_sell_item_id': lowSellItemId,
      if (hsnCode != null) 'hsn_code': hsnCode,
      if (lastSyncedAt != null) 'last_synced_at': lastSyncedAt,
    });
  }

  ItemsCompanion copyWith({
    Value<int>? itemId,
    Value<String>? name,
    Value<String>? category,
    Value<int?>? supplierId,
    Value<String?>? itemNumber,
    Value<String>? description,
    Value<double>? costPrice,
    Value<double>? unitPrice,
    Value<double>? reorderLevel,
    Value<double>? receivingQuantity,
    Value<String?>? picFilename,
    Value<bool>? allowAltDescription,
    Value<bool>? isSerialized,
    Value<int>? stockType,
    Value<int>? itemType,
    Value<bool>? deleted,
    Value<bool>? allowBooking,
    Value<int>? bookingSlotDuration,
    Value<int>? maxCapacityPerSlot,
    Value<int?>? taxCategoryId,
    Value<double>? qtyPerPack,
    Value<String?>? packName,
    Value<int?>? lowSellItemId,
    Value<String>? hsnCode,
    Value<DateTime?>? lastSyncedAt,
  }) {
    return ItemsCompanion(
      itemId: itemId ?? this.itemId,
      name: name ?? this.name,
      category: category ?? this.category,
      supplierId: supplierId ?? this.supplierId,
      itemNumber: itemNumber ?? this.itemNumber,
      description: description ?? this.description,
      costPrice: costPrice ?? this.costPrice,
      unitPrice: unitPrice ?? this.unitPrice,
      reorderLevel: reorderLevel ?? this.reorderLevel,
      receivingQuantity: receivingQuantity ?? this.receivingQuantity,
      picFilename: picFilename ?? this.picFilename,
      allowAltDescription: allowAltDescription ?? this.allowAltDescription,
      isSerialized: isSerialized ?? this.isSerialized,
      stockType: stockType ?? this.stockType,
      itemType: itemType ?? this.itemType,
      deleted: deleted ?? this.deleted,
      allowBooking: allowBooking ?? this.allowBooking,
      bookingSlotDuration: bookingSlotDuration ?? this.bookingSlotDuration,
      maxCapacityPerSlot: maxCapacityPerSlot ?? this.maxCapacityPerSlot,
      taxCategoryId: taxCategoryId ?? this.taxCategoryId,
      qtyPerPack: qtyPerPack ?? this.qtyPerPack,
      packName: packName ?? this.packName,
      lowSellItemId: lowSellItemId ?? this.lowSellItemId,
      hsnCode: hsnCode ?? this.hsnCode,
      lastSyncedAt: lastSyncedAt ?? this.lastSyncedAt,
    );
  }

  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    if (itemId.present) {
      map['item_id'] = Variable<int>(itemId.value);
    }
    if (name.present) {
      map['name'] = Variable<String>(name.value);
    }
    if (category.present) {
      map['category'] = Variable<String>(category.value);
    }
    if (supplierId.present) {
      map['supplier_id'] = Variable<int>(supplierId.value);
    }
    if (itemNumber.present) {
      map['item_number'] = Variable<String>(itemNumber.value);
    }
    if (description.present) {
      map['description'] = Variable<String>(description.value);
    }
    if (costPrice.present) {
      map['cost_price'] = Variable<double>(costPrice.value);
    }
    if (unitPrice.present) {
      map['unit_price'] = Variable<double>(unitPrice.value);
    }
    if (reorderLevel.present) {
      map['reorder_level'] = Variable<double>(reorderLevel.value);
    }
    if (receivingQuantity.present) {
      map['receiving_quantity'] = Variable<double>(receivingQuantity.value);
    }
    if (picFilename.present) {
      map['pic_filename'] = Variable<String>(picFilename.value);
    }
    if (allowAltDescription.present) {
      map['allow_alt_description'] = Variable<bool>(allowAltDescription.value);
    }
    if (isSerialized.present) {
      map['is_serialized'] = Variable<bool>(isSerialized.value);
    }
    if (stockType.present) {
      map['stock_type'] = Variable<int>(stockType.value);
    }
    if (itemType.present) {
      map['item_type'] = Variable<int>(itemType.value);
    }
    if (deleted.present) {
      map['deleted'] = Variable<bool>(deleted.value);
    }
    if (allowBooking.present) {
      map['allow_booking'] = Variable<bool>(allowBooking.value);
    }
    if (bookingSlotDuration.present) {
      map['booking_slot_duration'] = Variable<int>(bookingSlotDuration.value);
    }
    if (maxCapacityPerSlot.present) {
      map['max_capacity_per_slot'] = Variable<int>(maxCapacityPerSlot.value);
    }
    if (taxCategoryId.present) {
      map['tax_category_id'] = Variable<int>(taxCategoryId.value);
    }
    if (qtyPerPack.present) {
      map['qty_per_pack'] = Variable<double>(qtyPerPack.value);
    }
    if (packName.present) {
      map['pack_name'] = Variable<String>(packName.value);
    }
    if (lowSellItemId.present) {
      map['low_sell_item_id'] = Variable<int>(lowSellItemId.value);
    }
    if (hsnCode.present) {
      map['hsn_code'] = Variable<String>(hsnCode.value);
    }
    if (lastSyncedAt.present) {
      map['last_synced_at'] = Variable<DateTime>(lastSyncedAt.value);
    }
    return map;
  }

  @override
  String toString() {
    return (StringBuffer('ItemsCompanion(')
          ..write('itemId: $itemId, ')
          ..write('name: $name, ')
          ..write('category: $category, ')
          ..write('supplierId: $supplierId, ')
          ..write('itemNumber: $itemNumber, ')
          ..write('description: $description, ')
          ..write('costPrice: $costPrice, ')
          ..write('unitPrice: $unitPrice, ')
          ..write('reorderLevel: $reorderLevel, ')
          ..write('receivingQuantity: $receivingQuantity, ')
          ..write('picFilename: $picFilename, ')
          ..write('allowAltDescription: $allowAltDescription, ')
          ..write('isSerialized: $isSerialized, ')
          ..write('stockType: $stockType, ')
          ..write('itemType: $itemType, ')
          ..write('deleted: $deleted, ')
          ..write('allowBooking: $allowBooking, ')
          ..write('bookingSlotDuration: $bookingSlotDuration, ')
          ..write('maxCapacityPerSlot: $maxCapacityPerSlot, ')
          ..write('taxCategoryId: $taxCategoryId, ')
          ..write('qtyPerPack: $qtyPerPack, ')
          ..write('packName: $packName, ')
          ..write('lowSellItemId: $lowSellItemId, ')
          ..write('hsnCode: $hsnCode, ')
          ..write('lastSyncedAt: $lastSyncedAt')
          ..write(')'))
        .toString();
  }
}

class $ItemQuantitiesTable extends ItemQuantities
    with TableInfo<$ItemQuantitiesTable, ItemQuantityEntity> {
  @override
  final GeneratedDatabase attachedDatabase;
  final String? _alias;
  $ItemQuantitiesTable(this.attachedDatabase, [this._alias]);
  static const VerificationMeta _itemIdMeta = const VerificationMeta('itemId');
  @override
  late final GeneratedColumn<int> itemId = GeneratedColumn<int>(
    'item_id',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _locationIdMeta = const VerificationMeta(
    'locationId',
  );
  @override
  late final GeneratedColumn<int> locationId = GeneratedColumn<int>(
    'location_id',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _quantityMeta = const VerificationMeta(
    'quantity',
  );
  @override
  late final GeneratedColumn<double> quantity = GeneratedColumn<double>(
    'quantity',
    aliasedName,
    false,
    type: DriftSqlType.double,
    requiredDuringInsert: false,
    defaultValue: const Constant(0),
  );
  static const VerificationMeta _lastSyncedAtMeta = const VerificationMeta(
    'lastSyncedAt',
  );
  @override
  late final GeneratedColumn<DateTime> lastSyncedAt = GeneratedColumn<DateTime>(
    'last_synced_at',
    aliasedName,
    true,
    type: DriftSqlType.dateTime,
    requiredDuringInsert: false,
  );
  @override
  List<GeneratedColumn> get $columns => [
    itemId,
    locationId,
    quantity,
    lastSyncedAt,
  ];
  @override
  String get aliasedName => _alias ?? actualTableName;
  @override
  String get actualTableName => $name;
  static const String $name = 'item_quantities';
  @override
  VerificationContext validateIntegrity(
    Insertable<ItemQuantityEntity> instance, {
    bool isInserting = false,
  }) {
    final context = VerificationContext();
    final data = instance.toColumns(true);
    if (data.containsKey('item_id')) {
      context.handle(
        _itemIdMeta,
        itemId.isAcceptableOrUnknown(data['item_id']!, _itemIdMeta),
      );
    } else if (isInserting) {
      context.missing(_itemIdMeta);
    }
    if (data.containsKey('location_id')) {
      context.handle(
        _locationIdMeta,
        locationId.isAcceptableOrUnknown(data['location_id']!, _locationIdMeta),
      );
    } else if (isInserting) {
      context.missing(_locationIdMeta);
    }
    if (data.containsKey('quantity')) {
      context.handle(
        _quantityMeta,
        quantity.isAcceptableOrUnknown(data['quantity']!, _quantityMeta),
      );
    }
    if (data.containsKey('last_synced_at')) {
      context.handle(
        _lastSyncedAtMeta,
        lastSyncedAt.isAcceptableOrUnknown(
          data['last_synced_at']!,
          _lastSyncedAtMeta,
        ),
      );
    }
    return context;
  }

  @override
  Set<GeneratedColumn> get $primaryKey => {itemId, locationId};
  @override
  ItemQuantityEntity map(Map<String, dynamic> data, {String? tablePrefix}) {
    final effectivePrefix = tablePrefix != null ? '$tablePrefix.' : '';
    return ItemQuantityEntity(
      itemId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}item_id'],
      )!,
      locationId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}location_id'],
      )!,
      quantity: attachedDatabase.typeMapping.read(
        DriftSqlType.double,
        data['${effectivePrefix}quantity'],
      )!,
      lastSyncedAt: attachedDatabase.typeMapping.read(
        DriftSqlType.dateTime,
        data['${effectivePrefix}last_synced_at'],
      ),
    );
  }

  @override
  $ItemQuantitiesTable createAlias(String alias) {
    return $ItemQuantitiesTable(attachedDatabase, alias);
  }
}

class ItemQuantityEntity extends DataClass
    implements Insertable<ItemQuantityEntity> {
  final int itemId;
  final int locationId;
  final double quantity;
  final DateTime? lastSyncedAt;
  const ItemQuantityEntity({
    required this.itemId,
    required this.locationId,
    required this.quantity,
    this.lastSyncedAt,
  });
  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    map['item_id'] = Variable<int>(itemId);
    map['location_id'] = Variable<int>(locationId);
    map['quantity'] = Variable<double>(quantity);
    if (!nullToAbsent || lastSyncedAt != null) {
      map['last_synced_at'] = Variable<DateTime>(lastSyncedAt);
    }
    return map;
  }

  ItemQuantitiesCompanion toCompanion(bool nullToAbsent) {
    return ItemQuantitiesCompanion(
      itemId: Value(itemId),
      locationId: Value(locationId),
      quantity: Value(quantity),
      lastSyncedAt: lastSyncedAt == null && nullToAbsent
          ? const Value.absent()
          : Value(lastSyncedAt),
    );
  }

  factory ItemQuantityEntity.fromJson(
    Map<String, dynamic> json, {
    ValueSerializer? serializer,
  }) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return ItemQuantityEntity(
      itemId: serializer.fromJson<int>(json['itemId']),
      locationId: serializer.fromJson<int>(json['locationId']),
      quantity: serializer.fromJson<double>(json['quantity']),
      lastSyncedAt: serializer.fromJson<DateTime?>(json['lastSyncedAt']),
    );
  }
  @override
  Map<String, dynamic> toJson({ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return <String, dynamic>{
      'itemId': serializer.toJson<int>(itemId),
      'locationId': serializer.toJson<int>(locationId),
      'quantity': serializer.toJson<double>(quantity),
      'lastSyncedAt': serializer.toJson<DateTime?>(lastSyncedAt),
    };
  }

  ItemQuantityEntity copyWith({
    int? itemId,
    int? locationId,
    double? quantity,
    Value<DateTime?> lastSyncedAt = const Value.absent(),
  }) => ItemQuantityEntity(
    itemId: itemId ?? this.itemId,
    locationId: locationId ?? this.locationId,
    quantity: quantity ?? this.quantity,
    lastSyncedAt: lastSyncedAt.present ? lastSyncedAt.value : this.lastSyncedAt,
  );
  ItemQuantityEntity copyWithCompanion(ItemQuantitiesCompanion data) {
    return ItemQuantityEntity(
      itemId: data.itemId.present ? data.itemId.value : this.itemId,
      locationId: data.locationId.present
          ? data.locationId.value
          : this.locationId,
      quantity: data.quantity.present ? data.quantity.value : this.quantity,
      lastSyncedAt: data.lastSyncedAt.present
          ? data.lastSyncedAt.value
          : this.lastSyncedAt,
    );
  }

  @override
  String toString() {
    return (StringBuffer('ItemQuantityEntity(')
          ..write('itemId: $itemId, ')
          ..write('locationId: $locationId, ')
          ..write('quantity: $quantity, ')
          ..write('lastSyncedAt: $lastSyncedAt')
          ..write(')'))
        .toString();
  }

  @override
  int get hashCode => Object.hash(itemId, locationId, quantity, lastSyncedAt);
  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      (other is ItemQuantityEntity &&
          other.itemId == this.itemId &&
          other.locationId == this.locationId &&
          other.quantity == this.quantity &&
          other.lastSyncedAt == this.lastSyncedAt);
}

class ItemQuantitiesCompanion extends UpdateCompanion<ItemQuantityEntity> {
  final Value<int> itemId;
  final Value<int> locationId;
  final Value<double> quantity;
  final Value<DateTime?> lastSyncedAt;
  final Value<int> rowid;
  const ItemQuantitiesCompanion({
    this.itemId = const Value.absent(),
    this.locationId = const Value.absent(),
    this.quantity = const Value.absent(),
    this.lastSyncedAt = const Value.absent(),
    this.rowid = const Value.absent(),
  });
  ItemQuantitiesCompanion.insert({
    required int itemId,
    required int locationId,
    this.quantity = const Value.absent(),
    this.lastSyncedAt = const Value.absent(),
    this.rowid = const Value.absent(),
  }) : itemId = Value(itemId),
       locationId = Value(locationId);
  static Insertable<ItemQuantityEntity> custom({
    Expression<int>? itemId,
    Expression<int>? locationId,
    Expression<double>? quantity,
    Expression<DateTime>? lastSyncedAt,
    Expression<int>? rowid,
  }) {
    return RawValuesInsertable({
      if (itemId != null) 'item_id': itemId,
      if (locationId != null) 'location_id': locationId,
      if (quantity != null) 'quantity': quantity,
      if (lastSyncedAt != null) 'last_synced_at': lastSyncedAt,
      if (rowid != null) 'rowid': rowid,
    });
  }

  ItemQuantitiesCompanion copyWith({
    Value<int>? itemId,
    Value<int>? locationId,
    Value<double>? quantity,
    Value<DateTime?>? lastSyncedAt,
    Value<int>? rowid,
  }) {
    return ItemQuantitiesCompanion(
      itemId: itemId ?? this.itemId,
      locationId: locationId ?? this.locationId,
      quantity: quantity ?? this.quantity,
      lastSyncedAt: lastSyncedAt ?? this.lastSyncedAt,
      rowid: rowid ?? this.rowid,
    );
  }

  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    if (itemId.present) {
      map['item_id'] = Variable<int>(itemId.value);
    }
    if (locationId.present) {
      map['location_id'] = Variable<int>(locationId.value);
    }
    if (quantity.present) {
      map['quantity'] = Variable<double>(quantity.value);
    }
    if (lastSyncedAt.present) {
      map['last_synced_at'] = Variable<DateTime>(lastSyncedAt.value);
    }
    if (rowid.present) {
      map['rowid'] = Variable<int>(rowid.value);
    }
    return map;
  }

  @override
  String toString() {
    return (StringBuffer('ItemQuantitiesCompanion(')
          ..write('itemId: $itemId, ')
          ..write('locationId: $locationId, ')
          ..write('quantity: $quantity, ')
          ..write('lastSyncedAt: $lastSyncedAt, ')
          ..write('rowid: $rowid')
          ..write(')'))
        .toString();
  }
}

class $StockLocationsTable extends StockLocations
    with TableInfo<$StockLocationsTable, StockLocation> {
  @override
  final GeneratedDatabase attachedDatabase;
  final String? _alias;
  $StockLocationsTable(this.attachedDatabase, [this._alias]);
  static const VerificationMeta _locationIdMeta = const VerificationMeta(
    'locationId',
  );
  @override
  late final GeneratedColumn<int> locationId = GeneratedColumn<int>(
    'location_id',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _locationNameMeta = const VerificationMeta(
    'locationName',
  );
  @override
  late final GeneratedColumn<String> locationName = GeneratedColumn<String>(
    'location_name',
    aliasedName,
    false,
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _deletedMeta = const VerificationMeta(
    'deleted',
  );
  @override
  late final GeneratedColumn<bool> deleted = GeneratedColumn<bool>(
    'deleted',
    aliasedName,
    false,
    type: DriftSqlType.bool,
    requiredDuringInsert: false,
    defaultConstraints: GeneratedColumn.constraintIsAlways(
      'CHECK ("deleted" IN (0, 1))',
    ),
    defaultValue: const Constant(false),
  );
  @override
  List<GeneratedColumn> get $columns => [locationId, locationName, deleted];
  @override
  String get aliasedName => _alias ?? actualTableName;
  @override
  String get actualTableName => $name;
  static const String $name = 'stock_locations';
  @override
  VerificationContext validateIntegrity(
    Insertable<StockLocation> instance, {
    bool isInserting = false,
  }) {
    final context = VerificationContext();
    final data = instance.toColumns(true);
    if (data.containsKey('location_id')) {
      context.handle(
        _locationIdMeta,
        locationId.isAcceptableOrUnknown(data['location_id']!, _locationIdMeta),
      );
    }
    if (data.containsKey('location_name')) {
      context.handle(
        _locationNameMeta,
        locationName.isAcceptableOrUnknown(
          data['location_name']!,
          _locationNameMeta,
        ),
      );
    } else if (isInserting) {
      context.missing(_locationNameMeta);
    }
    if (data.containsKey('deleted')) {
      context.handle(
        _deletedMeta,
        deleted.isAcceptableOrUnknown(data['deleted']!, _deletedMeta),
      );
    }
    return context;
  }

  @override
  Set<GeneratedColumn> get $primaryKey => {locationId};
  @override
  StockLocation map(Map<String, dynamic> data, {String? tablePrefix}) {
    final effectivePrefix = tablePrefix != null ? '$tablePrefix.' : '';
    return StockLocation(
      locationId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}location_id'],
      )!,
      locationName: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}location_name'],
      )!,
      deleted: attachedDatabase.typeMapping.read(
        DriftSqlType.bool,
        data['${effectivePrefix}deleted'],
      )!,
    );
  }

  @override
  $StockLocationsTable createAlias(String alias) {
    return $StockLocationsTable(attachedDatabase, alias);
  }
}

class StockLocation extends DataClass implements Insertable<StockLocation> {
  final int locationId;
  final String locationName;
  final bool deleted;
  const StockLocation({
    required this.locationId,
    required this.locationName,
    required this.deleted,
  });
  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    map['location_id'] = Variable<int>(locationId);
    map['location_name'] = Variable<String>(locationName);
    map['deleted'] = Variable<bool>(deleted);
    return map;
  }

  StockLocationsCompanion toCompanion(bool nullToAbsent) {
    return StockLocationsCompanion(
      locationId: Value(locationId),
      locationName: Value(locationName),
      deleted: Value(deleted),
    );
  }

  factory StockLocation.fromJson(
    Map<String, dynamic> json, {
    ValueSerializer? serializer,
  }) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return StockLocation(
      locationId: serializer.fromJson<int>(json['locationId']),
      locationName: serializer.fromJson<String>(json['locationName']),
      deleted: serializer.fromJson<bool>(json['deleted']),
    );
  }
  @override
  Map<String, dynamic> toJson({ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return <String, dynamic>{
      'locationId': serializer.toJson<int>(locationId),
      'locationName': serializer.toJson<String>(locationName),
      'deleted': serializer.toJson<bool>(deleted),
    };
  }

  StockLocation copyWith({
    int? locationId,
    String? locationName,
    bool? deleted,
  }) => StockLocation(
    locationId: locationId ?? this.locationId,
    locationName: locationName ?? this.locationName,
    deleted: deleted ?? this.deleted,
  );
  StockLocation copyWithCompanion(StockLocationsCompanion data) {
    return StockLocation(
      locationId: data.locationId.present
          ? data.locationId.value
          : this.locationId,
      locationName: data.locationName.present
          ? data.locationName.value
          : this.locationName,
      deleted: data.deleted.present ? data.deleted.value : this.deleted,
    );
  }

  @override
  String toString() {
    return (StringBuffer('StockLocation(')
          ..write('locationId: $locationId, ')
          ..write('locationName: $locationName, ')
          ..write('deleted: $deleted')
          ..write(')'))
        .toString();
  }

  @override
  int get hashCode => Object.hash(locationId, locationName, deleted);
  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      (other is StockLocation &&
          other.locationId == this.locationId &&
          other.locationName == this.locationName &&
          other.deleted == this.deleted);
}

class StockLocationsCompanion extends UpdateCompanion<StockLocation> {
  final Value<int> locationId;
  final Value<String> locationName;
  final Value<bool> deleted;
  const StockLocationsCompanion({
    this.locationId = const Value.absent(),
    this.locationName = const Value.absent(),
    this.deleted = const Value.absent(),
  });
  StockLocationsCompanion.insert({
    this.locationId = const Value.absent(),
    required String locationName,
    this.deleted = const Value.absent(),
  }) : locationName = Value(locationName);
  static Insertable<StockLocation> custom({
    Expression<int>? locationId,
    Expression<String>? locationName,
    Expression<bool>? deleted,
  }) {
    return RawValuesInsertable({
      if (locationId != null) 'location_id': locationId,
      if (locationName != null) 'location_name': locationName,
      if (deleted != null) 'deleted': deleted,
    });
  }

  StockLocationsCompanion copyWith({
    Value<int>? locationId,
    Value<String>? locationName,
    Value<bool>? deleted,
  }) {
    return StockLocationsCompanion(
      locationId: locationId ?? this.locationId,
      locationName: locationName ?? this.locationName,
      deleted: deleted ?? this.deleted,
    );
  }

  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    if (locationId.present) {
      map['location_id'] = Variable<int>(locationId.value);
    }
    if (locationName.present) {
      map['location_name'] = Variable<String>(locationName.value);
    }
    if (deleted.present) {
      map['deleted'] = Variable<bool>(deleted.value);
    }
    return map;
  }

  @override
  String toString() {
    return (StringBuffer('StockLocationsCompanion(')
          ..write('locationId: $locationId, ')
          ..write('locationName: $locationName, ')
          ..write('deleted: $deleted')
          ..write(')'))
        .toString();
  }
}

class $EmployeeLocationPermissionsTable extends EmployeeLocationPermissions
    with
        TableInfo<
          $EmployeeLocationPermissionsTable,
          EmployeeLocationPermission
        > {
  @override
  final GeneratedDatabase attachedDatabase;
  final String? _alias;
  $EmployeeLocationPermissionsTable(this.attachedDatabase, [this._alias]);
  static const VerificationMeta _personIdMeta = const VerificationMeta(
    'personId',
  );
  @override
  late final GeneratedColumn<int> personId = GeneratedColumn<int>(
    'person_id',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _locationIdMeta = const VerificationMeta(
    'locationId',
  );
  @override
  late final GeneratedColumn<int> locationId = GeneratedColumn<int>(
    'location_id',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _moduleMeta = const VerificationMeta('module');
  @override
  late final GeneratedColumn<String> module = GeneratedColumn<String>(
    'module',
    aliasedName,
    false,
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  @override
  List<GeneratedColumn> get $columns => [personId, locationId, module];
  @override
  String get aliasedName => _alias ?? actualTableName;
  @override
  String get actualTableName => $name;
  static const String $name = 'employee_location_permissions';
  @override
  VerificationContext validateIntegrity(
    Insertable<EmployeeLocationPermission> instance, {
    bool isInserting = false,
  }) {
    final context = VerificationContext();
    final data = instance.toColumns(true);
    if (data.containsKey('person_id')) {
      context.handle(
        _personIdMeta,
        personId.isAcceptableOrUnknown(data['person_id']!, _personIdMeta),
      );
    } else if (isInserting) {
      context.missing(_personIdMeta);
    }
    if (data.containsKey('location_id')) {
      context.handle(
        _locationIdMeta,
        locationId.isAcceptableOrUnknown(data['location_id']!, _locationIdMeta),
      );
    } else if (isInserting) {
      context.missing(_locationIdMeta);
    }
    if (data.containsKey('module')) {
      context.handle(
        _moduleMeta,
        module.isAcceptableOrUnknown(data['module']!, _moduleMeta),
      );
    } else if (isInserting) {
      context.missing(_moduleMeta);
    }
    return context;
  }

  @override
  Set<GeneratedColumn> get $primaryKey => {personId, locationId, module};
  @override
  EmployeeLocationPermission map(
    Map<String, dynamic> data, {
    String? tablePrefix,
  }) {
    final effectivePrefix = tablePrefix != null ? '$tablePrefix.' : '';
    return EmployeeLocationPermission(
      personId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}person_id'],
      )!,
      locationId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}location_id'],
      )!,
      module: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}module'],
      )!,
    );
  }

  @override
  $EmployeeLocationPermissionsTable createAlias(String alias) {
    return $EmployeeLocationPermissionsTable(attachedDatabase, alias);
  }
}

class EmployeeLocationPermission extends DataClass
    implements Insertable<EmployeeLocationPermission> {
  final int personId;
  final int locationId;
  final String module;
  const EmployeeLocationPermission({
    required this.personId,
    required this.locationId,
    required this.module,
  });
  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    map['person_id'] = Variable<int>(personId);
    map['location_id'] = Variable<int>(locationId);
    map['module'] = Variable<String>(module);
    return map;
  }

  EmployeeLocationPermissionsCompanion toCompanion(bool nullToAbsent) {
    return EmployeeLocationPermissionsCompanion(
      personId: Value(personId),
      locationId: Value(locationId),
      module: Value(module),
    );
  }

  factory EmployeeLocationPermission.fromJson(
    Map<String, dynamic> json, {
    ValueSerializer? serializer,
  }) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return EmployeeLocationPermission(
      personId: serializer.fromJson<int>(json['personId']),
      locationId: serializer.fromJson<int>(json['locationId']),
      module: serializer.fromJson<String>(json['module']),
    );
  }
  @override
  Map<String, dynamic> toJson({ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return <String, dynamic>{
      'personId': serializer.toJson<int>(personId),
      'locationId': serializer.toJson<int>(locationId),
      'module': serializer.toJson<String>(module),
    };
  }

  EmployeeLocationPermission copyWith({
    int? personId,
    int? locationId,
    String? module,
  }) => EmployeeLocationPermission(
    personId: personId ?? this.personId,
    locationId: locationId ?? this.locationId,
    module: module ?? this.module,
  );
  EmployeeLocationPermission copyWithCompanion(
    EmployeeLocationPermissionsCompanion data,
  ) {
    return EmployeeLocationPermission(
      personId: data.personId.present ? data.personId.value : this.personId,
      locationId: data.locationId.present
          ? data.locationId.value
          : this.locationId,
      module: data.module.present ? data.module.value : this.module,
    );
  }

  @override
  String toString() {
    return (StringBuffer('EmployeeLocationPermission(')
          ..write('personId: $personId, ')
          ..write('locationId: $locationId, ')
          ..write('module: $module')
          ..write(')'))
        .toString();
  }

  @override
  int get hashCode => Object.hash(personId, locationId, module);
  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      (other is EmployeeLocationPermission &&
          other.personId == this.personId &&
          other.locationId == this.locationId &&
          other.module == this.module);
}

class EmployeeLocationPermissionsCompanion
    extends UpdateCompanion<EmployeeLocationPermission> {
  final Value<int> personId;
  final Value<int> locationId;
  final Value<String> module;
  final Value<int> rowid;
  const EmployeeLocationPermissionsCompanion({
    this.personId = const Value.absent(),
    this.locationId = const Value.absent(),
    this.module = const Value.absent(),
    this.rowid = const Value.absent(),
  });
  EmployeeLocationPermissionsCompanion.insert({
    required int personId,
    required int locationId,
    required String module,
    this.rowid = const Value.absent(),
  }) : personId = Value(personId),
       locationId = Value(locationId),
       module = Value(module);
  static Insertable<EmployeeLocationPermission> custom({
    Expression<int>? personId,
    Expression<int>? locationId,
    Expression<String>? module,
    Expression<int>? rowid,
  }) {
    return RawValuesInsertable({
      if (personId != null) 'person_id': personId,
      if (locationId != null) 'location_id': locationId,
      if (module != null) 'module': module,
      if (rowid != null) 'rowid': rowid,
    });
  }

  EmployeeLocationPermissionsCompanion copyWith({
    Value<int>? personId,
    Value<int>? locationId,
    Value<String>? module,
    Value<int>? rowid,
  }) {
    return EmployeeLocationPermissionsCompanion(
      personId: personId ?? this.personId,
      locationId: locationId ?? this.locationId,
      module: module ?? this.module,
      rowid: rowid ?? this.rowid,
    );
  }

  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    if (personId.present) {
      map['person_id'] = Variable<int>(personId.value);
    }
    if (locationId.present) {
      map['location_id'] = Variable<int>(locationId.value);
    }
    if (module.present) {
      map['module'] = Variable<String>(module.value);
    }
    if (rowid.present) {
      map['rowid'] = Variable<int>(rowid.value);
    }
    return map;
  }

  @override
  String toString() {
    return (StringBuffer('EmployeeLocationPermissionsCompanion(')
          ..write('personId: $personId, ')
          ..write('locationId: $locationId, ')
          ..write('module: $module, ')
          ..write('rowid: $rowid')
          ..write(')'))
        .toString();
  }
}

class $SalesTable extends Sales with TableInfo<$SalesTable, Sale> {
  @override
  final GeneratedDatabase attachedDatabase;
  final String? _alias;
  $SalesTable(this.attachedDatabase, [this._alias]);
  static const VerificationMeta _saleIdMeta = const VerificationMeta('saleId');
  @override
  late final GeneratedColumn<int> saleId = GeneratedColumn<int>(
    'sale_id',
    aliasedName,
    false,
    hasAutoIncrement: true,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
    defaultConstraints: GeneratedColumn.constraintIsAlways(
      'PRIMARY KEY AUTOINCREMENT',
    ),
  );
  static const VerificationMeta _saleTimeMeta = const VerificationMeta(
    'saleTime',
  );
  @override
  late final GeneratedColumn<DateTime> saleTime = GeneratedColumn<DateTime>(
    'sale_time',
    aliasedName,
    false,
    type: DriftSqlType.dateTime,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _customerIdMeta = const VerificationMeta(
    'customerId',
  );
  @override
  late final GeneratedColumn<int> customerId = GeneratedColumn<int>(
    'customer_id',
    aliasedName,
    true,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _employeeIdMeta = const VerificationMeta(
    'employeeId',
  );
  @override
  late final GeneratedColumn<int> employeeId = GeneratedColumn<int>(
    'employee_id',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _commentMeta = const VerificationMeta(
    'comment',
  );
  @override
  late final GeneratedColumn<String> comment = GeneratedColumn<String>(
    'comment',
    aliasedName,
    true,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _subtotalMeta = const VerificationMeta(
    'subtotal',
  );
  @override
  late final GeneratedColumn<double> subtotal = GeneratedColumn<double>(
    'subtotal',
    aliasedName,
    false,
    type: DriftSqlType.double,
    requiredDuringInsert: false,
    defaultValue: const Constant(0.0),
  );
  static const VerificationMeta _taxMeta = const VerificationMeta('tax');
  @override
  late final GeneratedColumn<double> tax = GeneratedColumn<double>(
    'tax',
    aliasedName,
    false,
    type: DriftSqlType.double,
    requiredDuringInsert: false,
    defaultValue: const Constant(0.0),
  );
  static const VerificationMeta _totalMeta = const VerificationMeta('total');
  @override
  late final GeneratedColumn<double> total = GeneratedColumn<double>(
    'total',
    aliasedName,
    false,
    type: DriftSqlType.double,
    requiredDuringInsert: false,
    defaultValue: const Constant(0.0),
  );
  static const VerificationMeta _invoiceNumberMeta = const VerificationMeta(
    'invoiceNumber',
  );
  @override
  late final GeneratedColumn<int> invoiceNumber = GeneratedColumn<int>(
    'invoice_number',
    aliasedName,
    true,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _saleStatusMeta = const VerificationMeta(
    'saleStatus',
  );
  @override
  late final GeneratedColumn<String> saleStatus = GeneratedColumn<String>(
    'sale_status',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 20),
    type: DriftSqlType.string,
    requiredDuringInsert: false,
    defaultValue: const Constant('completed'),
  );
  static const VerificationMeta _syncedMeta = const VerificationMeta('synced');
  @override
  late final GeneratedColumn<bool> synced = GeneratedColumn<bool>(
    'synced',
    aliasedName,
    false,
    type: DriftSqlType.bool,
    requiredDuringInsert: false,
    defaultConstraints: GeneratedColumn.constraintIsAlways(
      'CHECK ("synced" IN (0, 1))',
    ),
    defaultValue: const Constant(false),
  );
  static const VerificationMeta _lastSyncedAtMeta = const VerificationMeta(
    'lastSyncedAt',
  );
  @override
  late final GeneratedColumn<DateTime> lastSyncedAt = GeneratedColumn<DateTime>(
    'last_synced_at',
    aliasedName,
    true,
    type: DriftSqlType.dateTime,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _remoteSaleIdMeta = const VerificationMeta(
    'remoteSaleId',
  );
  @override
  late final GeneratedColumn<int> remoteSaleId = GeneratedColumn<int>(
    'remote_sale_id',
    aliasedName,
    true,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
  );
  @override
  List<GeneratedColumn> get $columns => [
    saleId,
    saleTime,
    customerId,
    employeeId,
    comment,
    subtotal,
    tax,
    total,
    invoiceNumber,
    saleStatus,
    synced,
    lastSyncedAt,
    remoteSaleId,
  ];
  @override
  String get aliasedName => _alias ?? actualTableName;
  @override
  String get actualTableName => $name;
  static const String $name = 'sales';
  @override
  VerificationContext validateIntegrity(
    Insertable<Sale> instance, {
    bool isInserting = false,
  }) {
    final context = VerificationContext();
    final data = instance.toColumns(true);
    if (data.containsKey('sale_id')) {
      context.handle(
        _saleIdMeta,
        saleId.isAcceptableOrUnknown(data['sale_id']!, _saleIdMeta),
      );
    }
    if (data.containsKey('sale_time')) {
      context.handle(
        _saleTimeMeta,
        saleTime.isAcceptableOrUnknown(data['sale_time']!, _saleTimeMeta),
      );
    } else if (isInserting) {
      context.missing(_saleTimeMeta);
    }
    if (data.containsKey('customer_id')) {
      context.handle(
        _customerIdMeta,
        customerId.isAcceptableOrUnknown(data['customer_id']!, _customerIdMeta),
      );
    }
    if (data.containsKey('employee_id')) {
      context.handle(
        _employeeIdMeta,
        employeeId.isAcceptableOrUnknown(data['employee_id']!, _employeeIdMeta),
      );
    } else if (isInserting) {
      context.missing(_employeeIdMeta);
    }
    if (data.containsKey('comment')) {
      context.handle(
        _commentMeta,
        comment.isAcceptableOrUnknown(data['comment']!, _commentMeta),
      );
    }
    if (data.containsKey('subtotal')) {
      context.handle(
        _subtotalMeta,
        subtotal.isAcceptableOrUnknown(data['subtotal']!, _subtotalMeta),
      );
    }
    if (data.containsKey('tax')) {
      context.handle(
        _taxMeta,
        tax.isAcceptableOrUnknown(data['tax']!, _taxMeta),
      );
    }
    if (data.containsKey('total')) {
      context.handle(
        _totalMeta,
        total.isAcceptableOrUnknown(data['total']!, _totalMeta),
      );
    }
    if (data.containsKey('invoice_number')) {
      context.handle(
        _invoiceNumberMeta,
        invoiceNumber.isAcceptableOrUnknown(
          data['invoice_number']!,
          _invoiceNumberMeta,
        ),
      );
    }
    if (data.containsKey('sale_status')) {
      context.handle(
        _saleStatusMeta,
        saleStatus.isAcceptableOrUnknown(data['sale_status']!, _saleStatusMeta),
      );
    }
    if (data.containsKey('synced')) {
      context.handle(
        _syncedMeta,
        synced.isAcceptableOrUnknown(data['synced']!, _syncedMeta),
      );
    }
    if (data.containsKey('last_synced_at')) {
      context.handle(
        _lastSyncedAtMeta,
        lastSyncedAt.isAcceptableOrUnknown(
          data['last_synced_at']!,
          _lastSyncedAtMeta,
        ),
      );
    }
    if (data.containsKey('remote_sale_id')) {
      context.handle(
        _remoteSaleIdMeta,
        remoteSaleId.isAcceptableOrUnknown(
          data['remote_sale_id']!,
          _remoteSaleIdMeta,
        ),
      );
    }
    return context;
  }

  @override
  Set<GeneratedColumn> get $primaryKey => {saleId};
  @override
  Sale map(Map<String, dynamic> data, {String? tablePrefix}) {
    final effectivePrefix = tablePrefix != null ? '$tablePrefix.' : '';
    return Sale(
      saleId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}sale_id'],
      )!,
      saleTime: attachedDatabase.typeMapping.read(
        DriftSqlType.dateTime,
        data['${effectivePrefix}sale_time'],
      )!,
      customerId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}customer_id'],
      ),
      employeeId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}employee_id'],
      )!,
      comment: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}comment'],
      ),
      subtotal: attachedDatabase.typeMapping.read(
        DriftSqlType.double,
        data['${effectivePrefix}subtotal'],
      )!,
      tax: attachedDatabase.typeMapping.read(
        DriftSqlType.double,
        data['${effectivePrefix}tax'],
      )!,
      total: attachedDatabase.typeMapping.read(
        DriftSqlType.double,
        data['${effectivePrefix}total'],
      )!,
      invoiceNumber: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}invoice_number'],
      ),
      saleStatus: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}sale_status'],
      )!,
      synced: attachedDatabase.typeMapping.read(
        DriftSqlType.bool,
        data['${effectivePrefix}synced'],
      )!,
      lastSyncedAt: attachedDatabase.typeMapping.read(
        DriftSqlType.dateTime,
        data['${effectivePrefix}last_synced_at'],
      ),
      remoteSaleId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}remote_sale_id'],
      ),
    );
  }

  @override
  $SalesTable createAlias(String alias) {
    return $SalesTable(attachedDatabase, alias);
  }
}

class Sale extends DataClass implements Insertable<Sale> {
  final int saleId;
  final DateTime saleTime;
  final int? customerId;
  final int employeeId;
  final String? comment;
  final double subtotal;
  final double tax;
  final double total;
  final int? invoiceNumber;
  final String saleStatus;
  final bool synced;
  final DateTime? lastSyncedAt;
  final int? remoteSaleId;
  const Sale({
    required this.saleId,
    required this.saleTime,
    this.customerId,
    required this.employeeId,
    this.comment,
    required this.subtotal,
    required this.tax,
    required this.total,
    this.invoiceNumber,
    required this.saleStatus,
    required this.synced,
    this.lastSyncedAt,
    this.remoteSaleId,
  });
  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    map['sale_id'] = Variable<int>(saleId);
    map['sale_time'] = Variable<DateTime>(saleTime);
    if (!nullToAbsent || customerId != null) {
      map['customer_id'] = Variable<int>(customerId);
    }
    map['employee_id'] = Variable<int>(employeeId);
    if (!nullToAbsent || comment != null) {
      map['comment'] = Variable<String>(comment);
    }
    map['subtotal'] = Variable<double>(subtotal);
    map['tax'] = Variable<double>(tax);
    map['total'] = Variable<double>(total);
    if (!nullToAbsent || invoiceNumber != null) {
      map['invoice_number'] = Variable<int>(invoiceNumber);
    }
    map['sale_status'] = Variable<String>(saleStatus);
    map['synced'] = Variable<bool>(synced);
    if (!nullToAbsent || lastSyncedAt != null) {
      map['last_synced_at'] = Variable<DateTime>(lastSyncedAt);
    }
    if (!nullToAbsent || remoteSaleId != null) {
      map['remote_sale_id'] = Variable<int>(remoteSaleId);
    }
    return map;
  }

  SalesCompanion toCompanion(bool nullToAbsent) {
    return SalesCompanion(
      saleId: Value(saleId),
      saleTime: Value(saleTime),
      customerId: customerId == null && nullToAbsent
          ? const Value.absent()
          : Value(customerId),
      employeeId: Value(employeeId),
      comment: comment == null && nullToAbsent
          ? const Value.absent()
          : Value(comment),
      subtotal: Value(subtotal),
      tax: Value(tax),
      total: Value(total),
      invoiceNumber: invoiceNumber == null && nullToAbsent
          ? const Value.absent()
          : Value(invoiceNumber),
      saleStatus: Value(saleStatus),
      synced: Value(synced),
      lastSyncedAt: lastSyncedAt == null && nullToAbsent
          ? const Value.absent()
          : Value(lastSyncedAt),
      remoteSaleId: remoteSaleId == null && nullToAbsent
          ? const Value.absent()
          : Value(remoteSaleId),
    );
  }

  factory Sale.fromJson(
    Map<String, dynamic> json, {
    ValueSerializer? serializer,
  }) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return Sale(
      saleId: serializer.fromJson<int>(json['saleId']),
      saleTime: serializer.fromJson<DateTime>(json['saleTime']),
      customerId: serializer.fromJson<int?>(json['customerId']),
      employeeId: serializer.fromJson<int>(json['employeeId']),
      comment: serializer.fromJson<String?>(json['comment']),
      subtotal: serializer.fromJson<double>(json['subtotal']),
      tax: serializer.fromJson<double>(json['tax']),
      total: serializer.fromJson<double>(json['total']),
      invoiceNumber: serializer.fromJson<int?>(json['invoiceNumber']),
      saleStatus: serializer.fromJson<String>(json['saleStatus']),
      synced: serializer.fromJson<bool>(json['synced']),
      lastSyncedAt: serializer.fromJson<DateTime?>(json['lastSyncedAt']),
      remoteSaleId: serializer.fromJson<int?>(json['remoteSaleId']),
    );
  }
  @override
  Map<String, dynamic> toJson({ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return <String, dynamic>{
      'saleId': serializer.toJson<int>(saleId),
      'saleTime': serializer.toJson<DateTime>(saleTime),
      'customerId': serializer.toJson<int?>(customerId),
      'employeeId': serializer.toJson<int>(employeeId),
      'comment': serializer.toJson<String?>(comment),
      'subtotal': serializer.toJson<double>(subtotal),
      'tax': serializer.toJson<double>(tax),
      'total': serializer.toJson<double>(total),
      'invoiceNumber': serializer.toJson<int?>(invoiceNumber),
      'saleStatus': serializer.toJson<String>(saleStatus),
      'synced': serializer.toJson<bool>(synced),
      'lastSyncedAt': serializer.toJson<DateTime?>(lastSyncedAt),
      'remoteSaleId': serializer.toJson<int?>(remoteSaleId),
    };
  }

  Sale copyWith({
    int? saleId,
    DateTime? saleTime,
    Value<int?> customerId = const Value.absent(),
    int? employeeId,
    Value<String?> comment = const Value.absent(),
    double? subtotal,
    double? tax,
    double? total,
    Value<int?> invoiceNumber = const Value.absent(),
    String? saleStatus,
    bool? synced,
    Value<DateTime?> lastSyncedAt = const Value.absent(),
    Value<int?> remoteSaleId = const Value.absent(),
  }) => Sale(
    saleId: saleId ?? this.saleId,
    saleTime: saleTime ?? this.saleTime,
    customerId: customerId.present ? customerId.value : this.customerId,
    employeeId: employeeId ?? this.employeeId,
    comment: comment.present ? comment.value : this.comment,
    subtotal: subtotal ?? this.subtotal,
    tax: tax ?? this.tax,
    total: total ?? this.total,
    invoiceNumber: invoiceNumber.present
        ? invoiceNumber.value
        : this.invoiceNumber,
    saleStatus: saleStatus ?? this.saleStatus,
    synced: synced ?? this.synced,
    lastSyncedAt: lastSyncedAt.present ? lastSyncedAt.value : this.lastSyncedAt,
    remoteSaleId: remoteSaleId.present ? remoteSaleId.value : this.remoteSaleId,
  );
  Sale copyWithCompanion(SalesCompanion data) {
    return Sale(
      saleId: data.saleId.present ? data.saleId.value : this.saleId,
      saleTime: data.saleTime.present ? data.saleTime.value : this.saleTime,
      customerId: data.customerId.present
          ? data.customerId.value
          : this.customerId,
      employeeId: data.employeeId.present
          ? data.employeeId.value
          : this.employeeId,
      comment: data.comment.present ? data.comment.value : this.comment,
      subtotal: data.subtotal.present ? data.subtotal.value : this.subtotal,
      tax: data.tax.present ? data.tax.value : this.tax,
      total: data.total.present ? data.total.value : this.total,
      invoiceNumber: data.invoiceNumber.present
          ? data.invoiceNumber.value
          : this.invoiceNumber,
      saleStatus: data.saleStatus.present
          ? data.saleStatus.value
          : this.saleStatus,
      synced: data.synced.present ? data.synced.value : this.synced,
      lastSyncedAt: data.lastSyncedAt.present
          ? data.lastSyncedAt.value
          : this.lastSyncedAt,
      remoteSaleId: data.remoteSaleId.present
          ? data.remoteSaleId.value
          : this.remoteSaleId,
    );
  }

  @override
  String toString() {
    return (StringBuffer('Sale(')
          ..write('saleId: $saleId, ')
          ..write('saleTime: $saleTime, ')
          ..write('customerId: $customerId, ')
          ..write('employeeId: $employeeId, ')
          ..write('comment: $comment, ')
          ..write('subtotal: $subtotal, ')
          ..write('tax: $tax, ')
          ..write('total: $total, ')
          ..write('invoiceNumber: $invoiceNumber, ')
          ..write('saleStatus: $saleStatus, ')
          ..write('synced: $synced, ')
          ..write('lastSyncedAt: $lastSyncedAt, ')
          ..write('remoteSaleId: $remoteSaleId')
          ..write(')'))
        .toString();
  }

  @override
  int get hashCode => Object.hash(
    saleId,
    saleTime,
    customerId,
    employeeId,
    comment,
    subtotal,
    tax,
    total,
    invoiceNumber,
    saleStatus,
    synced,
    lastSyncedAt,
    remoteSaleId,
  );
  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      (other is Sale &&
          other.saleId == this.saleId &&
          other.saleTime == this.saleTime &&
          other.customerId == this.customerId &&
          other.employeeId == this.employeeId &&
          other.comment == this.comment &&
          other.subtotal == this.subtotal &&
          other.tax == this.tax &&
          other.total == this.total &&
          other.invoiceNumber == this.invoiceNumber &&
          other.saleStatus == this.saleStatus &&
          other.synced == this.synced &&
          other.lastSyncedAt == this.lastSyncedAt &&
          other.remoteSaleId == this.remoteSaleId);
}

class SalesCompanion extends UpdateCompanion<Sale> {
  final Value<int> saleId;
  final Value<DateTime> saleTime;
  final Value<int?> customerId;
  final Value<int> employeeId;
  final Value<String?> comment;
  final Value<double> subtotal;
  final Value<double> tax;
  final Value<double> total;
  final Value<int?> invoiceNumber;
  final Value<String> saleStatus;
  final Value<bool> synced;
  final Value<DateTime?> lastSyncedAt;
  final Value<int?> remoteSaleId;
  const SalesCompanion({
    this.saleId = const Value.absent(),
    this.saleTime = const Value.absent(),
    this.customerId = const Value.absent(),
    this.employeeId = const Value.absent(),
    this.comment = const Value.absent(),
    this.subtotal = const Value.absent(),
    this.tax = const Value.absent(),
    this.total = const Value.absent(),
    this.invoiceNumber = const Value.absent(),
    this.saleStatus = const Value.absent(),
    this.synced = const Value.absent(),
    this.lastSyncedAt = const Value.absent(),
    this.remoteSaleId = const Value.absent(),
  });
  SalesCompanion.insert({
    this.saleId = const Value.absent(),
    required DateTime saleTime,
    this.customerId = const Value.absent(),
    required int employeeId,
    this.comment = const Value.absent(),
    this.subtotal = const Value.absent(),
    this.tax = const Value.absent(),
    this.total = const Value.absent(),
    this.invoiceNumber = const Value.absent(),
    this.saleStatus = const Value.absent(),
    this.synced = const Value.absent(),
    this.lastSyncedAt = const Value.absent(),
    this.remoteSaleId = const Value.absent(),
  }) : saleTime = Value(saleTime),
       employeeId = Value(employeeId);
  static Insertable<Sale> custom({
    Expression<int>? saleId,
    Expression<DateTime>? saleTime,
    Expression<int>? customerId,
    Expression<int>? employeeId,
    Expression<String>? comment,
    Expression<double>? subtotal,
    Expression<double>? tax,
    Expression<double>? total,
    Expression<int>? invoiceNumber,
    Expression<String>? saleStatus,
    Expression<bool>? synced,
    Expression<DateTime>? lastSyncedAt,
    Expression<int>? remoteSaleId,
  }) {
    return RawValuesInsertable({
      if (saleId != null) 'sale_id': saleId,
      if (saleTime != null) 'sale_time': saleTime,
      if (customerId != null) 'customer_id': customerId,
      if (employeeId != null) 'employee_id': employeeId,
      if (comment != null) 'comment': comment,
      if (subtotal != null) 'subtotal': subtotal,
      if (tax != null) 'tax': tax,
      if (total != null) 'total': total,
      if (invoiceNumber != null) 'invoice_number': invoiceNumber,
      if (saleStatus != null) 'sale_status': saleStatus,
      if (synced != null) 'synced': synced,
      if (lastSyncedAt != null) 'last_synced_at': lastSyncedAt,
      if (remoteSaleId != null) 'remote_sale_id': remoteSaleId,
    });
  }

  SalesCompanion copyWith({
    Value<int>? saleId,
    Value<DateTime>? saleTime,
    Value<int?>? customerId,
    Value<int>? employeeId,
    Value<String?>? comment,
    Value<double>? subtotal,
    Value<double>? tax,
    Value<double>? total,
    Value<int?>? invoiceNumber,
    Value<String>? saleStatus,
    Value<bool>? synced,
    Value<DateTime?>? lastSyncedAt,
    Value<int?>? remoteSaleId,
  }) {
    return SalesCompanion(
      saleId: saleId ?? this.saleId,
      saleTime: saleTime ?? this.saleTime,
      customerId: customerId ?? this.customerId,
      employeeId: employeeId ?? this.employeeId,
      comment: comment ?? this.comment,
      subtotal: subtotal ?? this.subtotal,
      tax: tax ?? this.tax,
      total: total ?? this.total,
      invoiceNumber: invoiceNumber ?? this.invoiceNumber,
      saleStatus: saleStatus ?? this.saleStatus,
      synced: synced ?? this.synced,
      lastSyncedAt: lastSyncedAt ?? this.lastSyncedAt,
      remoteSaleId: remoteSaleId ?? this.remoteSaleId,
    );
  }

  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    if (saleId.present) {
      map['sale_id'] = Variable<int>(saleId.value);
    }
    if (saleTime.present) {
      map['sale_time'] = Variable<DateTime>(saleTime.value);
    }
    if (customerId.present) {
      map['customer_id'] = Variable<int>(customerId.value);
    }
    if (employeeId.present) {
      map['employee_id'] = Variable<int>(employeeId.value);
    }
    if (comment.present) {
      map['comment'] = Variable<String>(comment.value);
    }
    if (subtotal.present) {
      map['subtotal'] = Variable<double>(subtotal.value);
    }
    if (tax.present) {
      map['tax'] = Variable<double>(tax.value);
    }
    if (total.present) {
      map['total'] = Variable<double>(total.value);
    }
    if (invoiceNumber.present) {
      map['invoice_number'] = Variable<int>(invoiceNumber.value);
    }
    if (saleStatus.present) {
      map['sale_status'] = Variable<String>(saleStatus.value);
    }
    if (synced.present) {
      map['synced'] = Variable<bool>(synced.value);
    }
    if (lastSyncedAt.present) {
      map['last_synced_at'] = Variable<DateTime>(lastSyncedAt.value);
    }
    if (remoteSaleId.present) {
      map['remote_sale_id'] = Variable<int>(remoteSaleId.value);
    }
    return map;
  }

  @override
  String toString() {
    return (StringBuffer('SalesCompanion(')
          ..write('saleId: $saleId, ')
          ..write('saleTime: $saleTime, ')
          ..write('customerId: $customerId, ')
          ..write('employeeId: $employeeId, ')
          ..write('comment: $comment, ')
          ..write('subtotal: $subtotal, ')
          ..write('tax: $tax, ')
          ..write('total: $total, ')
          ..write('invoiceNumber: $invoiceNumber, ')
          ..write('saleStatus: $saleStatus, ')
          ..write('synced: $synced, ')
          ..write('lastSyncedAt: $lastSyncedAt, ')
          ..write('remoteSaleId: $remoteSaleId')
          ..write(')'))
        .toString();
  }
}

class $SaleItemsTable extends SaleItems
    with TableInfo<$SaleItemsTable, SaleItem> {
  @override
  final GeneratedDatabase attachedDatabase;
  final String? _alias;
  $SaleItemsTable(this.attachedDatabase, [this._alias]);
  static const VerificationMeta _saleItemIdMeta = const VerificationMeta(
    'saleItemId',
  );
  @override
  late final GeneratedColumn<int> saleItemId = GeneratedColumn<int>(
    'sale_item_id',
    aliasedName,
    false,
    hasAutoIncrement: true,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
    defaultConstraints: GeneratedColumn.constraintIsAlways(
      'PRIMARY KEY AUTOINCREMENT',
    ),
  );
  static const VerificationMeta _saleIdMeta = const VerificationMeta('saleId');
  @override
  late final GeneratedColumn<int> saleId = GeneratedColumn<int>(
    'sale_id',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _itemIdMeta = const VerificationMeta('itemId');
  @override
  late final GeneratedColumn<int> itemId = GeneratedColumn<int>(
    'item_id',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _descriptionMeta = const VerificationMeta(
    'description',
  );
  @override
  late final GeneratedColumn<String> description = GeneratedColumn<String>(
    'description',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _serialNumberMeta = const VerificationMeta(
    'serialNumber',
  );
  @override
  late final GeneratedColumn<String> serialNumber = GeneratedColumn<String>(
    'serial_number',
    aliasedName,
    true,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _lineNumberMeta = const VerificationMeta(
    'lineNumber',
  );
  @override
  late final GeneratedColumn<int> lineNumber = GeneratedColumn<int>(
    'line_number',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _quantityPurchasedMeta = const VerificationMeta(
    'quantityPurchased',
  );
  @override
  late final GeneratedColumn<double> quantityPurchased =
      GeneratedColumn<double>(
        'quantity_purchased',
        aliasedName,
        false,
        type: DriftSqlType.double,
        requiredDuringInsert: true,
      );
  static const VerificationMeta _itemCostPriceMeta = const VerificationMeta(
    'itemCostPrice',
  );
  @override
  late final GeneratedColumn<double> itemCostPrice = GeneratedColumn<double>(
    'item_cost_price',
    aliasedName,
    false,
    type: DriftSqlType.double,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _itemUnitPriceMeta = const VerificationMeta(
    'itemUnitPrice',
  );
  @override
  late final GeneratedColumn<double> itemUnitPrice = GeneratedColumn<double>(
    'item_unit_price',
    aliasedName,
    false,
    type: DriftSqlType.double,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _discountPercentMeta = const VerificationMeta(
    'discountPercent',
  );
  @override
  late final GeneratedColumn<double> discountPercent = GeneratedColumn<double>(
    'discount_percent',
    aliasedName,
    false,
    type: DriftSqlType.double,
    requiredDuringInsert: false,
    defaultValue: const Constant(0.0),
  );
  static const VerificationMeta _itemTaxMeta = const VerificationMeta(
    'itemTax',
  );
  @override
  late final GeneratedColumn<double> itemTax = GeneratedColumn<double>(
    'item_tax',
    aliasedName,
    false,
    type: DriftSqlType.double,
    requiredDuringInsert: false,
    defaultValue: const Constant(0.0),
  );
  static const VerificationMeta _itemLocationMeta = const VerificationMeta(
    'itemLocation',
  );
  @override
  late final GeneratedColumn<int> itemLocation = GeneratedColumn<int>(
    'item_location',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: true,
  );
  @override
  List<GeneratedColumn> get $columns => [
    saleItemId,
    saleId,
    itemId,
    description,
    serialNumber,
    lineNumber,
    quantityPurchased,
    itemCostPrice,
    itemUnitPrice,
    discountPercent,
    itemTax,
    itemLocation,
  ];
  @override
  String get aliasedName => _alias ?? actualTableName;
  @override
  String get actualTableName => $name;
  static const String $name = 'sale_items';
  @override
  VerificationContext validateIntegrity(
    Insertable<SaleItem> instance, {
    bool isInserting = false,
  }) {
    final context = VerificationContext();
    final data = instance.toColumns(true);
    if (data.containsKey('sale_item_id')) {
      context.handle(
        _saleItemIdMeta,
        saleItemId.isAcceptableOrUnknown(
          data['sale_item_id']!,
          _saleItemIdMeta,
        ),
      );
    }
    if (data.containsKey('sale_id')) {
      context.handle(
        _saleIdMeta,
        saleId.isAcceptableOrUnknown(data['sale_id']!, _saleIdMeta),
      );
    } else if (isInserting) {
      context.missing(_saleIdMeta);
    }
    if (data.containsKey('item_id')) {
      context.handle(
        _itemIdMeta,
        itemId.isAcceptableOrUnknown(data['item_id']!, _itemIdMeta),
      );
    } else if (isInserting) {
      context.missing(_itemIdMeta);
    }
    if (data.containsKey('description')) {
      context.handle(
        _descriptionMeta,
        description.isAcceptableOrUnknown(
          data['description']!,
          _descriptionMeta,
        ),
      );
    } else if (isInserting) {
      context.missing(_descriptionMeta);
    }
    if (data.containsKey('serial_number')) {
      context.handle(
        _serialNumberMeta,
        serialNumber.isAcceptableOrUnknown(
          data['serial_number']!,
          _serialNumberMeta,
        ),
      );
    }
    if (data.containsKey('line_number')) {
      context.handle(
        _lineNumberMeta,
        lineNumber.isAcceptableOrUnknown(data['line_number']!, _lineNumberMeta),
      );
    } else if (isInserting) {
      context.missing(_lineNumberMeta);
    }
    if (data.containsKey('quantity_purchased')) {
      context.handle(
        _quantityPurchasedMeta,
        quantityPurchased.isAcceptableOrUnknown(
          data['quantity_purchased']!,
          _quantityPurchasedMeta,
        ),
      );
    } else if (isInserting) {
      context.missing(_quantityPurchasedMeta);
    }
    if (data.containsKey('item_cost_price')) {
      context.handle(
        _itemCostPriceMeta,
        itemCostPrice.isAcceptableOrUnknown(
          data['item_cost_price']!,
          _itemCostPriceMeta,
        ),
      );
    } else if (isInserting) {
      context.missing(_itemCostPriceMeta);
    }
    if (data.containsKey('item_unit_price')) {
      context.handle(
        _itemUnitPriceMeta,
        itemUnitPrice.isAcceptableOrUnknown(
          data['item_unit_price']!,
          _itemUnitPriceMeta,
        ),
      );
    } else if (isInserting) {
      context.missing(_itemUnitPriceMeta);
    }
    if (data.containsKey('discount_percent')) {
      context.handle(
        _discountPercentMeta,
        discountPercent.isAcceptableOrUnknown(
          data['discount_percent']!,
          _discountPercentMeta,
        ),
      );
    }
    if (data.containsKey('item_tax')) {
      context.handle(
        _itemTaxMeta,
        itemTax.isAcceptableOrUnknown(data['item_tax']!, _itemTaxMeta),
      );
    }
    if (data.containsKey('item_location')) {
      context.handle(
        _itemLocationMeta,
        itemLocation.isAcceptableOrUnknown(
          data['item_location']!,
          _itemLocationMeta,
        ),
      );
    } else if (isInserting) {
      context.missing(_itemLocationMeta);
    }
    return context;
  }

  @override
  Set<GeneratedColumn> get $primaryKey => {saleItemId};
  @override
  SaleItem map(Map<String, dynamic> data, {String? tablePrefix}) {
    final effectivePrefix = tablePrefix != null ? '$tablePrefix.' : '';
    return SaleItem(
      saleItemId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}sale_item_id'],
      )!,
      saleId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}sale_id'],
      )!,
      itemId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}item_id'],
      )!,
      description: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}description'],
      )!,
      serialNumber: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}serial_number'],
      ),
      lineNumber: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}line_number'],
      )!,
      quantityPurchased: attachedDatabase.typeMapping.read(
        DriftSqlType.double,
        data['${effectivePrefix}quantity_purchased'],
      )!,
      itemCostPrice: attachedDatabase.typeMapping.read(
        DriftSqlType.double,
        data['${effectivePrefix}item_cost_price'],
      )!,
      itemUnitPrice: attachedDatabase.typeMapping.read(
        DriftSqlType.double,
        data['${effectivePrefix}item_unit_price'],
      )!,
      discountPercent: attachedDatabase.typeMapping.read(
        DriftSqlType.double,
        data['${effectivePrefix}discount_percent'],
      )!,
      itemTax: attachedDatabase.typeMapping.read(
        DriftSqlType.double,
        data['${effectivePrefix}item_tax'],
      )!,
      itemLocation: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}item_location'],
      )!,
    );
  }

  @override
  $SaleItemsTable createAlias(String alias) {
    return $SaleItemsTable(attachedDatabase, alias);
  }
}

class SaleItem extends DataClass implements Insertable<SaleItem> {
  final int saleItemId;
  final int saleId;
  final int itemId;
  final String description;
  final String? serialNumber;
  final int lineNumber;
  final double quantityPurchased;
  final double itemCostPrice;
  final double itemUnitPrice;
  final double discountPercent;
  final double itemTax;
  final int itemLocation;
  const SaleItem({
    required this.saleItemId,
    required this.saleId,
    required this.itemId,
    required this.description,
    this.serialNumber,
    required this.lineNumber,
    required this.quantityPurchased,
    required this.itemCostPrice,
    required this.itemUnitPrice,
    required this.discountPercent,
    required this.itemTax,
    required this.itemLocation,
  });
  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    map['sale_item_id'] = Variable<int>(saleItemId);
    map['sale_id'] = Variable<int>(saleId);
    map['item_id'] = Variable<int>(itemId);
    map['description'] = Variable<String>(description);
    if (!nullToAbsent || serialNumber != null) {
      map['serial_number'] = Variable<String>(serialNumber);
    }
    map['line_number'] = Variable<int>(lineNumber);
    map['quantity_purchased'] = Variable<double>(quantityPurchased);
    map['item_cost_price'] = Variable<double>(itemCostPrice);
    map['item_unit_price'] = Variable<double>(itemUnitPrice);
    map['discount_percent'] = Variable<double>(discountPercent);
    map['item_tax'] = Variable<double>(itemTax);
    map['item_location'] = Variable<int>(itemLocation);
    return map;
  }

  SaleItemsCompanion toCompanion(bool nullToAbsent) {
    return SaleItemsCompanion(
      saleItemId: Value(saleItemId),
      saleId: Value(saleId),
      itemId: Value(itemId),
      description: Value(description),
      serialNumber: serialNumber == null && nullToAbsent
          ? const Value.absent()
          : Value(serialNumber),
      lineNumber: Value(lineNumber),
      quantityPurchased: Value(quantityPurchased),
      itemCostPrice: Value(itemCostPrice),
      itemUnitPrice: Value(itemUnitPrice),
      discountPercent: Value(discountPercent),
      itemTax: Value(itemTax),
      itemLocation: Value(itemLocation),
    );
  }

  factory SaleItem.fromJson(
    Map<String, dynamic> json, {
    ValueSerializer? serializer,
  }) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return SaleItem(
      saleItemId: serializer.fromJson<int>(json['saleItemId']),
      saleId: serializer.fromJson<int>(json['saleId']),
      itemId: serializer.fromJson<int>(json['itemId']),
      description: serializer.fromJson<String>(json['description']),
      serialNumber: serializer.fromJson<String?>(json['serialNumber']),
      lineNumber: serializer.fromJson<int>(json['lineNumber']),
      quantityPurchased: serializer.fromJson<double>(json['quantityPurchased']),
      itemCostPrice: serializer.fromJson<double>(json['itemCostPrice']),
      itemUnitPrice: serializer.fromJson<double>(json['itemUnitPrice']),
      discountPercent: serializer.fromJson<double>(json['discountPercent']),
      itemTax: serializer.fromJson<double>(json['itemTax']),
      itemLocation: serializer.fromJson<int>(json['itemLocation']),
    );
  }
  @override
  Map<String, dynamic> toJson({ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return <String, dynamic>{
      'saleItemId': serializer.toJson<int>(saleItemId),
      'saleId': serializer.toJson<int>(saleId),
      'itemId': serializer.toJson<int>(itemId),
      'description': serializer.toJson<String>(description),
      'serialNumber': serializer.toJson<String?>(serialNumber),
      'lineNumber': serializer.toJson<int>(lineNumber),
      'quantityPurchased': serializer.toJson<double>(quantityPurchased),
      'itemCostPrice': serializer.toJson<double>(itemCostPrice),
      'itemUnitPrice': serializer.toJson<double>(itemUnitPrice),
      'discountPercent': serializer.toJson<double>(discountPercent),
      'itemTax': serializer.toJson<double>(itemTax),
      'itemLocation': serializer.toJson<int>(itemLocation),
    };
  }

  SaleItem copyWith({
    int? saleItemId,
    int? saleId,
    int? itemId,
    String? description,
    Value<String?> serialNumber = const Value.absent(),
    int? lineNumber,
    double? quantityPurchased,
    double? itemCostPrice,
    double? itemUnitPrice,
    double? discountPercent,
    double? itemTax,
    int? itemLocation,
  }) => SaleItem(
    saleItemId: saleItemId ?? this.saleItemId,
    saleId: saleId ?? this.saleId,
    itemId: itemId ?? this.itemId,
    description: description ?? this.description,
    serialNumber: serialNumber.present ? serialNumber.value : this.serialNumber,
    lineNumber: lineNumber ?? this.lineNumber,
    quantityPurchased: quantityPurchased ?? this.quantityPurchased,
    itemCostPrice: itemCostPrice ?? this.itemCostPrice,
    itemUnitPrice: itemUnitPrice ?? this.itemUnitPrice,
    discountPercent: discountPercent ?? this.discountPercent,
    itemTax: itemTax ?? this.itemTax,
    itemLocation: itemLocation ?? this.itemLocation,
  );
  SaleItem copyWithCompanion(SaleItemsCompanion data) {
    return SaleItem(
      saleItemId: data.saleItemId.present
          ? data.saleItemId.value
          : this.saleItemId,
      saleId: data.saleId.present ? data.saleId.value : this.saleId,
      itemId: data.itemId.present ? data.itemId.value : this.itemId,
      description: data.description.present
          ? data.description.value
          : this.description,
      serialNumber: data.serialNumber.present
          ? data.serialNumber.value
          : this.serialNumber,
      lineNumber: data.lineNumber.present
          ? data.lineNumber.value
          : this.lineNumber,
      quantityPurchased: data.quantityPurchased.present
          ? data.quantityPurchased.value
          : this.quantityPurchased,
      itemCostPrice: data.itemCostPrice.present
          ? data.itemCostPrice.value
          : this.itemCostPrice,
      itemUnitPrice: data.itemUnitPrice.present
          ? data.itemUnitPrice.value
          : this.itemUnitPrice,
      discountPercent: data.discountPercent.present
          ? data.discountPercent.value
          : this.discountPercent,
      itemTax: data.itemTax.present ? data.itemTax.value : this.itemTax,
      itemLocation: data.itemLocation.present
          ? data.itemLocation.value
          : this.itemLocation,
    );
  }

  @override
  String toString() {
    return (StringBuffer('SaleItem(')
          ..write('saleItemId: $saleItemId, ')
          ..write('saleId: $saleId, ')
          ..write('itemId: $itemId, ')
          ..write('description: $description, ')
          ..write('serialNumber: $serialNumber, ')
          ..write('lineNumber: $lineNumber, ')
          ..write('quantityPurchased: $quantityPurchased, ')
          ..write('itemCostPrice: $itemCostPrice, ')
          ..write('itemUnitPrice: $itemUnitPrice, ')
          ..write('discountPercent: $discountPercent, ')
          ..write('itemTax: $itemTax, ')
          ..write('itemLocation: $itemLocation')
          ..write(')'))
        .toString();
  }

  @override
  int get hashCode => Object.hash(
    saleItemId,
    saleId,
    itemId,
    description,
    serialNumber,
    lineNumber,
    quantityPurchased,
    itemCostPrice,
    itemUnitPrice,
    discountPercent,
    itemTax,
    itemLocation,
  );
  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      (other is SaleItem &&
          other.saleItemId == this.saleItemId &&
          other.saleId == this.saleId &&
          other.itemId == this.itemId &&
          other.description == this.description &&
          other.serialNumber == this.serialNumber &&
          other.lineNumber == this.lineNumber &&
          other.quantityPurchased == this.quantityPurchased &&
          other.itemCostPrice == this.itemCostPrice &&
          other.itemUnitPrice == this.itemUnitPrice &&
          other.discountPercent == this.discountPercent &&
          other.itemTax == this.itemTax &&
          other.itemLocation == this.itemLocation);
}

class SaleItemsCompanion extends UpdateCompanion<SaleItem> {
  final Value<int> saleItemId;
  final Value<int> saleId;
  final Value<int> itemId;
  final Value<String> description;
  final Value<String?> serialNumber;
  final Value<int> lineNumber;
  final Value<double> quantityPurchased;
  final Value<double> itemCostPrice;
  final Value<double> itemUnitPrice;
  final Value<double> discountPercent;
  final Value<double> itemTax;
  final Value<int> itemLocation;
  const SaleItemsCompanion({
    this.saleItemId = const Value.absent(),
    this.saleId = const Value.absent(),
    this.itemId = const Value.absent(),
    this.description = const Value.absent(),
    this.serialNumber = const Value.absent(),
    this.lineNumber = const Value.absent(),
    this.quantityPurchased = const Value.absent(),
    this.itemCostPrice = const Value.absent(),
    this.itemUnitPrice = const Value.absent(),
    this.discountPercent = const Value.absent(),
    this.itemTax = const Value.absent(),
    this.itemLocation = const Value.absent(),
  });
  SaleItemsCompanion.insert({
    this.saleItemId = const Value.absent(),
    required int saleId,
    required int itemId,
    required String description,
    this.serialNumber = const Value.absent(),
    required int lineNumber,
    required double quantityPurchased,
    required double itemCostPrice,
    required double itemUnitPrice,
    this.discountPercent = const Value.absent(),
    this.itemTax = const Value.absent(),
    required int itemLocation,
  }) : saleId = Value(saleId),
       itemId = Value(itemId),
       description = Value(description),
       lineNumber = Value(lineNumber),
       quantityPurchased = Value(quantityPurchased),
       itemCostPrice = Value(itemCostPrice),
       itemUnitPrice = Value(itemUnitPrice),
       itemLocation = Value(itemLocation);
  static Insertable<SaleItem> custom({
    Expression<int>? saleItemId,
    Expression<int>? saleId,
    Expression<int>? itemId,
    Expression<String>? description,
    Expression<String>? serialNumber,
    Expression<int>? lineNumber,
    Expression<double>? quantityPurchased,
    Expression<double>? itemCostPrice,
    Expression<double>? itemUnitPrice,
    Expression<double>? discountPercent,
    Expression<double>? itemTax,
    Expression<int>? itemLocation,
  }) {
    return RawValuesInsertable({
      if (saleItemId != null) 'sale_item_id': saleItemId,
      if (saleId != null) 'sale_id': saleId,
      if (itemId != null) 'item_id': itemId,
      if (description != null) 'description': description,
      if (serialNumber != null) 'serial_number': serialNumber,
      if (lineNumber != null) 'line_number': lineNumber,
      if (quantityPurchased != null) 'quantity_purchased': quantityPurchased,
      if (itemCostPrice != null) 'item_cost_price': itemCostPrice,
      if (itemUnitPrice != null) 'item_unit_price': itemUnitPrice,
      if (discountPercent != null) 'discount_percent': discountPercent,
      if (itemTax != null) 'item_tax': itemTax,
      if (itemLocation != null) 'item_location': itemLocation,
    });
  }

  SaleItemsCompanion copyWith({
    Value<int>? saleItemId,
    Value<int>? saleId,
    Value<int>? itemId,
    Value<String>? description,
    Value<String?>? serialNumber,
    Value<int>? lineNumber,
    Value<double>? quantityPurchased,
    Value<double>? itemCostPrice,
    Value<double>? itemUnitPrice,
    Value<double>? discountPercent,
    Value<double>? itemTax,
    Value<int>? itemLocation,
  }) {
    return SaleItemsCompanion(
      saleItemId: saleItemId ?? this.saleItemId,
      saleId: saleId ?? this.saleId,
      itemId: itemId ?? this.itemId,
      description: description ?? this.description,
      serialNumber: serialNumber ?? this.serialNumber,
      lineNumber: lineNumber ?? this.lineNumber,
      quantityPurchased: quantityPurchased ?? this.quantityPurchased,
      itemCostPrice: itemCostPrice ?? this.itemCostPrice,
      itemUnitPrice: itemUnitPrice ?? this.itemUnitPrice,
      discountPercent: discountPercent ?? this.discountPercent,
      itemTax: itemTax ?? this.itemTax,
      itemLocation: itemLocation ?? this.itemLocation,
    );
  }

  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    if (saleItemId.present) {
      map['sale_item_id'] = Variable<int>(saleItemId.value);
    }
    if (saleId.present) {
      map['sale_id'] = Variable<int>(saleId.value);
    }
    if (itemId.present) {
      map['item_id'] = Variable<int>(itemId.value);
    }
    if (description.present) {
      map['description'] = Variable<String>(description.value);
    }
    if (serialNumber.present) {
      map['serial_number'] = Variable<String>(serialNumber.value);
    }
    if (lineNumber.present) {
      map['line_number'] = Variable<int>(lineNumber.value);
    }
    if (quantityPurchased.present) {
      map['quantity_purchased'] = Variable<double>(quantityPurchased.value);
    }
    if (itemCostPrice.present) {
      map['item_cost_price'] = Variable<double>(itemCostPrice.value);
    }
    if (itemUnitPrice.present) {
      map['item_unit_price'] = Variable<double>(itemUnitPrice.value);
    }
    if (discountPercent.present) {
      map['discount_percent'] = Variable<double>(discountPercent.value);
    }
    if (itemTax.present) {
      map['item_tax'] = Variable<double>(itemTax.value);
    }
    if (itemLocation.present) {
      map['item_location'] = Variable<int>(itemLocation.value);
    }
    return map;
  }

  @override
  String toString() {
    return (StringBuffer('SaleItemsCompanion(')
          ..write('saleItemId: $saleItemId, ')
          ..write('saleId: $saleId, ')
          ..write('itemId: $itemId, ')
          ..write('description: $description, ')
          ..write('serialNumber: $serialNumber, ')
          ..write('lineNumber: $lineNumber, ')
          ..write('quantityPurchased: $quantityPurchased, ')
          ..write('itemCostPrice: $itemCostPrice, ')
          ..write('itemUnitPrice: $itemUnitPrice, ')
          ..write('discountPercent: $discountPercent, ')
          ..write('itemTax: $itemTax, ')
          ..write('itemLocation: $itemLocation')
          ..write(')'))
        .toString();
  }
}

class $SalesPaymentsTable extends SalesPayments
    with TableInfo<$SalesPaymentsTable, SalesPayment> {
  @override
  final GeneratedDatabase attachedDatabase;
  final String? _alias;
  $SalesPaymentsTable(this.attachedDatabase, [this._alias]);
  static const VerificationMeta _paymentIdMeta = const VerificationMeta(
    'paymentId',
  );
  @override
  late final GeneratedColumn<int> paymentId = GeneratedColumn<int>(
    'payment_id',
    aliasedName,
    false,
    hasAutoIncrement: true,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
    defaultConstraints: GeneratedColumn.constraintIsAlways(
      'PRIMARY KEY AUTOINCREMENT',
    ),
  );
  static const VerificationMeta _saleIdMeta = const VerificationMeta('saleId');
  @override
  late final GeneratedColumn<int> saleId = GeneratedColumn<int>(
    'sale_id',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _paymentTypeMeta = const VerificationMeta(
    'paymentType',
  );
  @override
  late final GeneratedColumn<String> paymentType = GeneratedColumn<String>(
    'payment_type',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 40),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _paymentAmountMeta = const VerificationMeta(
    'paymentAmount',
  );
  @override
  late final GeneratedColumn<double> paymentAmount = GeneratedColumn<double>(
    'payment_amount',
    aliasedName,
    false,
    type: DriftSqlType.double,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _paymentDateMeta = const VerificationMeta(
    'paymentDate',
  );
  @override
  late final GeneratedColumn<DateTime> paymentDate = GeneratedColumn<DateTime>(
    'payment_date',
    aliasedName,
    false,
    type: DriftSqlType.dateTime,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _employeeNameMeta = const VerificationMeta(
    'employeeName',
  );
  @override
  late final GeneratedColumn<String> employeeName = GeneratedColumn<String>(
    'employee_name',
    aliasedName,
    true,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _commentMeta = const VerificationMeta(
    'comment',
  );
  @override
  late final GeneratedColumn<String> comment = GeneratedColumn<String>(
    'comment',
    aliasedName,
    true,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 255),
    type: DriftSqlType.string,
    requiredDuringInsert: false,
  );
  @override
  List<GeneratedColumn> get $columns => [
    paymentId,
    saleId,
    paymentType,
    paymentAmount,
    paymentDate,
    employeeName,
    comment,
  ];
  @override
  String get aliasedName => _alias ?? actualTableName;
  @override
  String get actualTableName => $name;
  static const String $name = 'sales_payments';
  @override
  VerificationContext validateIntegrity(
    Insertable<SalesPayment> instance, {
    bool isInserting = false,
  }) {
    final context = VerificationContext();
    final data = instance.toColumns(true);
    if (data.containsKey('payment_id')) {
      context.handle(
        _paymentIdMeta,
        paymentId.isAcceptableOrUnknown(data['payment_id']!, _paymentIdMeta),
      );
    }
    if (data.containsKey('sale_id')) {
      context.handle(
        _saleIdMeta,
        saleId.isAcceptableOrUnknown(data['sale_id']!, _saleIdMeta),
      );
    } else if (isInserting) {
      context.missing(_saleIdMeta);
    }
    if (data.containsKey('payment_type')) {
      context.handle(
        _paymentTypeMeta,
        paymentType.isAcceptableOrUnknown(
          data['payment_type']!,
          _paymentTypeMeta,
        ),
      );
    } else if (isInserting) {
      context.missing(_paymentTypeMeta);
    }
    if (data.containsKey('payment_amount')) {
      context.handle(
        _paymentAmountMeta,
        paymentAmount.isAcceptableOrUnknown(
          data['payment_amount']!,
          _paymentAmountMeta,
        ),
      );
    } else if (isInserting) {
      context.missing(_paymentAmountMeta);
    }
    if (data.containsKey('payment_date')) {
      context.handle(
        _paymentDateMeta,
        paymentDate.isAcceptableOrUnknown(
          data['payment_date']!,
          _paymentDateMeta,
        ),
      );
    } else if (isInserting) {
      context.missing(_paymentDateMeta);
    }
    if (data.containsKey('employee_name')) {
      context.handle(
        _employeeNameMeta,
        employeeName.isAcceptableOrUnknown(
          data['employee_name']!,
          _employeeNameMeta,
        ),
      );
    }
    if (data.containsKey('comment')) {
      context.handle(
        _commentMeta,
        comment.isAcceptableOrUnknown(data['comment']!, _commentMeta),
      );
    }
    return context;
  }

  @override
  Set<GeneratedColumn> get $primaryKey => {paymentId};
  @override
  SalesPayment map(Map<String, dynamic> data, {String? tablePrefix}) {
    final effectivePrefix = tablePrefix != null ? '$tablePrefix.' : '';
    return SalesPayment(
      paymentId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}payment_id'],
      )!,
      saleId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}sale_id'],
      )!,
      paymentType: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}payment_type'],
      )!,
      paymentAmount: attachedDatabase.typeMapping.read(
        DriftSqlType.double,
        data['${effectivePrefix}payment_amount'],
      )!,
      paymentDate: attachedDatabase.typeMapping.read(
        DriftSqlType.dateTime,
        data['${effectivePrefix}payment_date'],
      )!,
      employeeName: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}employee_name'],
      ),
      comment: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}comment'],
      ),
    );
  }

  @override
  $SalesPaymentsTable createAlias(String alias) {
    return $SalesPaymentsTable(attachedDatabase, alias);
  }
}

class SalesPayment extends DataClass implements Insertable<SalesPayment> {
  final int paymentId;
  final int saleId;
  final String paymentType;
  final double paymentAmount;
  final DateTime paymentDate;
  final String? employeeName;
  final String? comment;
  const SalesPayment({
    required this.paymentId,
    required this.saleId,
    required this.paymentType,
    required this.paymentAmount,
    required this.paymentDate,
    this.employeeName,
    this.comment,
  });
  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    map['payment_id'] = Variable<int>(paymentId);
    map['sale_id'] = Variable<int>(saleId);
    map['payment_type'] = Variable<String>(paymentType);
    map['payment_amount'] = Variable<double>(paymentAmount);
    map['payment_date'] = Variable<DateTime>(paymentDate);
    if (!nullToAbsent || employeeName != null) {
      map['employee_name'] = Variable<String>(employeeName);
    }
    if (!nullToAbsent || comment != null) {
      map['comment'] = Variable<String>(comment);
    }
    return map;
  }

  SalesPaymentsCompanion toCompanion(bool nullToAbsent) {
    return SalesPaymentsCompanion(
      paymentId: Value(paymentId),
      saleId: Value(saleId),
      paymentType: Value(paymentType),
      paymentAmount: Value(paymentAmount),
      paymentDate: Value(paymentDate),
      employeeName: employeeName == null && nullToAbsent
          ? const Value.absent()
          : Value(employeeName),
      comment: comment == null && nullToAbsent
          ? const Value.absent()
          : Value(comment),
    );
  }

  factory SalesPayment.fromJson(
    Map<String, dynamic> json, {
    ValueSerializer? serializer,
  }) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return SalesPayment(
      paymentId: serializer.fromJson<int>(json['paymentId']),
      saleId: serializer.fromJson<int>(json['saleId']),
      paymentType: serializer.fromJson<String>(json['paymentType']),
      paymentAmount: serializer.fromJson<double>(json['paymentAmount']),
      paymentDate: serializer.fromJson<DateTime>(json['paymentDate']),
      employeeName: serializer.fromJson<String?>(json['employeeName']),
      comment: serializer.fromJson<String?>(json['comment']),
    );
  }
  @override
  Map<String, dynamic> toJson({ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return <String, dynamic>{
      'paymentId': serializer.toJson<int>(paymentId),
      'saleId': serializer.toJson<int>(saleId),
      'paymentType': serializer.toJson<String>(paymentType),
      'paymentAmount': serializer.toJson<double>(paymentAmount),
      'paymentDate': serializer.toJson<DateTime>(paymentDate),
      'employeeName': serializer.toJson<String?>(employeeName),
      'comment': serializer.toJson<String?>(comment),
    };
  }

  SalesPayment copyWith({
    int? paymentId,
    int? saleId,
    String? paymentType,
    double? paymentAmount,
    DateTime? paymentDate,
    Value<String?> employeeName = const Value.absent(),
    Value<String?> comment = const Value.absent(),
  }) => SalesPayment(
    paymentId: paymentId ?? this.paymentId,
    saleId: saleId ?? this.saleId,
    paymentType: paymentType ?? this.paymentType,
    paymentAmount: paymentAmount ?? this.paymentAmount,
    paymentDate: paymentDate ?? this.paymentDate,
    employeeName: employeeName.present ? employeeName.value : this.employeeName,
    comment: comment.present ? comment.value : this.comment,
  );
  SalesPayment copyWithCompanion(SalesPaymentsCompanion data) {
    return SalesPayment(
      paymentId: data.paymentId.present ? data.paymentId.value : this.paymentId,
      saleId: data.saleId.present ? data.saleId.value : this.saleId,
      paymentType: data.paymentType.present
          ? data.paymentType.value
          : this.paymentType,
      paymentAmount: data.paymentAmount.present
          ? data.paymentAmount.value
          : this.paymentAmount,
      paymentDate: data.paymentDate.present
          ? data.paymentDate.value
          : this.paymentDate,
      employeeName: data.employeeName.present
          ? data.employeeName.value
          : this.employeeName,
      comment: data.comment.present ? data.comment.value : this.comment,
    );
  }

  @override
  String toString() {
    return (StringBuffer('SalesPayment(')
          ..write('paymentId: $paymentId, ')
          ..write('saleId: $saleId, ')
          ..write('paymentType: $paymentType, ')
          ..write('paymentAmount: $paymentAmount, ')
          ..write('paymentDate: $paymentDate, ')
          ..write('employeeName: $employeeName, ')
          ..write('comment: $comment')
          ..write(')'))
        .toString();
  }

  @override
  int get hashCode => Object.hash(
    paymentId,
    saleId,
    paymentType,
    paymentAmount,
    paymentDate,
    employeeName,
    comment,
  );
  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      (other is SalesPayment &&
          other.paymentId == this.paymentId &&
          other.saleId == this.saleId &&
          other.paymentType == this.paymentType &&
          other.paymentAmount == this.paymentAmount &&
          other.paymentDate == this.paymentDate &&
          other.employeeName == this.employeeName &&
          other.comment == this.comment);
}

class SalesPaymentsCompanion extends UpdateCompanion<SalesPayment> {
  final Value<int> paymentId;
  final Value<int> saleId;
  final Value<String> paymentType;
  final Value<double> paymentAmount;
  final Value<DateTime> paymentDate;
  final Value<String?> employeeName;
  final Value<String?> comment;
  const SalesPaymentsCompanion({
    this.paymentId = const Value.absent(),
    this.saleId = const Value.absent(),
    this.paymentType = const Value.absent(),
    this.paymentAmount = const Value.absent(),
    this.paymentDate = const Value.absent(),
    this.employeeName = const Value.absent(),
    this.comment = const Value.absent(),
  });
  SalesPaymentsCompanion.insert({
    this.paymentId = const Value.absent(),
    required int saleId,
    required String paymentType,
    required double paymentAmount,
    required DateTime paymentDate,
    this.employeeName = const Value.absent(),
    this.comment = const Value.absent(),
  }) : saleId = Value(saleId),
       paymentType = Value(paymentType),
       paymentAmount = Value(paymentAmount),
       paymentDate = Value(paymentDate);
  static Insertable<SalesPayment> custom({
    Expression<int>? paymentId,
    Expression<int>? saleId,
    Expression<String>? paymentType,
    Expression<double>? paymentAmount,
    Expression<DateTime>? paymentDate,
    Expression<String>? employeeName,
    Expression<String>? comment,
  }) {
    return RawValuesInsertable({
      if (paymentId != null) 'payment_id': paymentId,
      if (saleId != null) 'sale_id': saleId,
      if (paymentType != null) 'payment_type': paymentType,
      if (paymentAmount != null) 'payment_amount': paymentAmount,
      if (paymentDate != null) 'payment_date': paymentDate,
      if (employeeName != null) 'employee_name': employeeName,
      if (comment != null) 'comment': comment,
    });
  }

  SalesPaymentsCompanion copyWith({
    Value<int>? paymentId,
    Value<int>? saleId,
    Value<String>? paymentType,
    Value<double>? paymentAmount,
    Value<DateTime>? paymentDate,
    Value<String?>? employeeName,
    Value<String?>? comment,
  }) {
    return SalesPaymentsCompanion(
      paymentId: paymentId ?? this.paymentId,
      saleId: saleId ?? this.saleId,
      paymentType: paymentType ?? this.paymentType,
      paymentAmount: paymentAmount ?? this.paymentAmount,
      paymentDate: paymentDate ?? this.paymentDate,
      employeeName: employeeName ?? this.employeeName,
      comment: comment ?? this.comment,
    );
  }

  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    if (paymentId.present) {
      map['payment_id'] = Variable<int>(paymentId.value);
    }
    if (saleId.present) {
      map['sale_id'] = Variable<int>(saleId.value);
    }
    if (paymentType.present) {
      map['payment_type'] = Variable<String>(paymentType.value);
    }
    if (paymentAmount.present) {
      map['payment_amount'] = Variable<double>(paymentAmount.value);
    }
    if (paymentDate.present) {
      map['payment_date'] = Variable<DateTime>(paymentDate.value);
    }
    if (employeeName.present) {
      map['employee_name'] = Variable<String>(employeeName.value);
    }
    if (comment.present) {
      map['comment'] = Variable<String>(comment.value);
    }
    return map;
  }

  @override
  String toString() {
    return (StringBuffer('SalesPaymentsCompanion(')
          ..write('paymentId: $paymentId, ')
          ..write('saleId: $saleId, ')
          ..write('paymentType: $paymentType, ')
          ..write('paymentAmount: $paymentAmount, ')
          ..write('paymentDate: $paymentDate, ')
          ..write('employeeName: $employeeName, ')
          ..write('comment: $comment')
          ..write(')'))
        .toString();
  }
}

class $SyncQueueTable extends SyncQueue
    with TableInfo<$SyncQueueTable, SyncQueueData> {
  @override
  final GeneratedDatabase attachedDatabase;
  final String? _alias;
  $SyncQueueTable(this.attachedDatabase, [this._alias]);
  static const VerificationMeta _idMeta = const VerificationMeta('id');
  @override
  late final GeneratedColumn<int> id = GeneratedColumn<int>(
    'id',
    aliasedName,
    false,
    hasAutoIncrement: true,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
    defaultConstraints: GeneratedColumn.constraintIsAlways(
      'PRIMARY KEY AUTOINCREMENT',
    ),
  );
  static const VerificationMeta _entityTypeMeta = const VerificationMeta(
    'entityType',
  );
  @override
  late final GeneratedColumn<String> entityType = GeneratedColumn<String>(
    'entity_type',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 50),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _entityIdMeta = const VerificationMeta(
    'entityId',
  );
  @override
  late final GeneratedColumn<int> entityId = GeneratedColumn<int>(
    'entity_id',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _operationMeta = const VerificationMeta(
    'operation',
  );
  @override
  late final GeneratedColumn<String> operation = GeneratedColumn<String>(
    'operation',
    aliasedName,
    false,
    additionalChecks: GeneratedColumn.checkTextLength(maxTextLength: 20),
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _payloadMeta = const VerificationMeta(
    'payload',
  );
  @override
  late final GeneratedColumn<String> payload = GeneratedColumn<String>(
    'payload',
    aliasedName,
    false,
    type: DriftSqlType.string,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _createdAtMeta = const VerificationMeta(
    'createdAt',
  );
  @override
  late final GeneratedColumn<DateTime> createdAt = GeneratedColumn<DateTime>(
    'created_at',
    aliasedName,
    false,
    type: DriftSqlType.dateTime,
    requiredDuringInsert: true,
  );
  static const VerificationMeta _retryCountMeta = const VerificationMeta(
    'retryCount',
  );
  @override
  late final GeneratedColumn<int> retryCount = GeneratedColumn<int>(
    'retry_count',
    aliasedName,
    false,
    type: DriftSqlType.int,
    requiredDuringInsert: false,
    defaultValue: const Constant(0),
  );
  static const VerificationMeta _lastErrorMeta = const VerificationMeta(
    'lastError',
  );
  @override
  late final GeneratedColumn<String> lastError = GeneratedColumn<String>(
    'last_error',
    aliasedName,
    true,
    type: DriftSqlType.string,
    requiredDuringInsert: false,
  );
  static const VerificationMeta _syncedMeta = const VerificationMeta('synced');
  @override
  late final GeneratedColumn<bool> synced = GeneratedColumn<bool>(
    'synced',
    aliasedName,
    false,
    type: DriftSqlType.bool,
    requiredDuringInsert: false,
    defaultConstraints: GeneratedColumn.constraintIsAlways(
      'CHECK ("synced" IN (0, 1))',
    ),
    defaultValue: const Constant(false),
  );
  static const VerificationMeta _syncedAtMeta = const VerificationMeta(
    'syncedAt',
  );
  @override
  late final GeneratedColumn<DateTime> syncedAt = GeneratedColumn<DateTime>(
    'synced_at',
    aliasedName,
    true,
    type: DriftSqlType.dateTime,
    requiredDuringInsert: false,
  );
  @override
  List<GeneratedColumn> get $columns => [
    id,
    entityType,
    entityId,
    operation,
    payload,
    createdAt,
    retryCount,
    lastError,
    synced,
    syncedAt,
  ];
  @override
  String get aliasedName => _alias ?? actualTableName;
  @override
  String get actualTableName => $name;
  static const String $name = 'sync_queue';
  @override
  VerificationContext validateIntegrity(
    Insertable<SyncQueueData> instance, {
    bool isInserting = false,
  }) {
    final context = VerificationContext();
    final data = instance.toColumns(true);
    if (data.containsKey('id')) {
      context.handle(_idMeta, id.isAcceptableOrUnknown(data['id']!, _idMeta));
    }
    if (data.containsKey('entity_type')) {
      context.handle(
        _entityTypeMeta,
        entityType.isAcceptableOrUnknown(data['entity_type']!, _entityTypeMeta),
      );
    } else if (isInserting) {
      context.missing(_entityTypeMeta);
    }
    if (data.containsKey('entity_id')) {
      context.handle(
        _entityIdMeta,
        entityId.isAcceptableOrUnknown(data['entity_id']!, _entityIdMeta),
      );
    } else if (isInserting) {
      context.missing(_entityIdMeta);
    }
    if (data.containsKey('operation')) {
      context.handle(
        _operationMeta,
        operation.isAcceptableOrUnknown(data['operation']!, _operationMeta),
      );
    } else if (isInserting) {
      context.missing(_operationMeta);
    }
    if (data.containsKey('payload')) {
      context.handle(
        _payloadMeta,
        payload.isAcceptableOrUnknown(data['payload']!, _payloadMeta),
      );
    } else if (isInserting) {
      context.missing(_payloadMeta);
    }
    if (data.containsKey('created_at')) {
      context.handle(
        _createdAtMeta,
        createdAt.isAcceptableOrUnknown(data['created_at']!, _createdAtMeta),
      );
    } else if (isInserting) {
      context.missing(_createdAtMeta);
    }
    if (data.containsKey('retry_count')) {
      context.handle(
        _retryCountMeta,
        retryCount.isAcceptableOrUnknown(data['retry_count']!, _retryCountMeta),
      );
    }
    if (data.containsKey('last_error')) {
      context.handle(
        _lastErrorMeta,
        lastError.isAcceptableOrUnknown(data['last_error']!, _lastErrorMeta),
      );
    }
    if (data.containsKey('synced')) {
      context.handle(
        _syncedMeta,
        synced.isAcceptableOrUnknown(data['synced']!, _syncedMeta),
      );
    }
    if (data.containsKey('synced_at')) {
      context.handle(
        _syncedAtMeta,
        syncedAt.isAcceptableOrUnknown(data['synced_at']!, _syncedAtMeta),
      );
    }
    return context;
  }

  @override
  Set<GeneratedColumn> get $primaryKey => {id};
  @override
  SyncQueueData map(Map<String, dynamic> data, {String? tablePrefix}) {
    final effectivePrefix = tablePrefix != null ? '$tablePrefix.' : '';
    return SyncQueueData(
      id: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}id'],
      )!,
      entityType: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}entity_type'],
      )!,
      entityId: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}entity_id'],
      )!,
      operation: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}operation'],
      )!,
      payload: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}payload'],
      )!,
      createdAt: attachedDatabase.typeMapping.read(
        DriftSqlType.dateTime,
        data['${effectivePrefix}created_at'],
      )!,
      retryCount: attachedDatabase.typeMapping.read(
        DriftSqlType.int,
        data['${effectivePrefix}retry_count'],
      )!,
      lastError: attachedDatabase.typeMapping.read(
        DriftSqlType.string,
        data['${effectivePrefix}last_error'],
      ),
      synced: attachedDatabase.typeMapping.read(
        DriftSqlType.bool,
        data['${effectivePrefix}synced'],
      )!,
      syncedAt: attachedDatabase.typeMapping.read(
        DriftSqlType.dateTime,
        data['${effectivePrefix}synced_at'],
      ),
    );
  }

  @override
  $SyncQueueTable createAlias(String alias) {
    return $SyncQueueTable(attachedDatabase, alias);
  }
}

class SyncQueueData extends DataClass implements Insertable<SyncQueueData> {
  final int id;
  final String entityType;
  final int entityId;
  final String operation;
  final String payload;
  final DateTime createdAt;
  final int retryCount;
  final String? lastError;
  final bool synced;
  final DateTime? syncedAt;
  const SyncQueueData({
    required this.id,
    required this.entityType,
    required this.entityId,
    required this.operation,
    required this.payload,
    required this.createdAt,
    required this.retryCount,
    this.lastError,
    required this.synced,
    this.syncedAt,
  });
  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    map['id'] = Variable<int>(id);
    map['entity_type'] = Variable<String>(entityType);
    map['entity_id'] = Variable<int>(entityId);
    map['operation'] = Variable<String>(operation);
    map['payload'] = Variable<String>(payload);
    map['created_at'] = Variable<DateTime>(createdAt);
    map['retry_count'] = Variable<int>(retryCount);
    if (!nullToAbsent || lastError != null) {
      map['last_error'] = Variable<String>(lastError);
    }
    map['synced'] = Variable<bool>(synced);
    if (!nullToAbsent || syncedAt != null) {
      map['synced_at'] = Variable<DateTime>(syncedAt);
    }
    return map;
  }

  SyncQueueCompanion toCompanion(bool nullToAbsent) {
    return SyncQueueCompanion(
      id: Value(id),
      entityType: Value(entityType),
      entityId: Value(entityId),
      operation: Value(operation),
      payload: Value(payload),
      createdAt: Value(createdAt),
      retryCount: Value(retryCount),
      lastError: lastError == null && nullToAbsent
          ? const Value.absent()
          : Value(lastError),
      synced: Value(synced),
      syncedAt: syncedAt == null && nullToAbsent
          ? const Value.absent()
          : Value(syncedAt),
    );
  }

  factory SyncQueueData.fromJson(
    Map<String, dynamic> json, {
    ValueSerializer? serializer,
  }) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return SyncQueueData(
      id: serializer.fromJson<int>(json['id']),
      entityType: serializer.fromJson<String>(json['entityType']),
      entityId: serializer.fromJson<int>(json['entityId']),
      operation: serializer.fromJson<String>(json['operation']),
      payload: serializer.fromJson<String>(json['payload']),
      createdAt: serializer.fromJson<DateTime>(json['createdAt']),
      retryCount: serializer.fromJson<int>(json['retryCount']),
      lastError: serializer.fromJson<String?>(json['lastError']),
      synced: serializer.fromJson<bool>(json['synced']),
      syncedAt: serializer.fromJson<DateTime?>(json['syncedAt']),
    );
  }
  @override
  Map<String, dynamic> toJson({ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return <String, dynamic>{
      'id': serializer.toJson<int>(id),
      'entityType': serializer.toJson<String>(entityType),
      'entityId': serializer.toJson<int>(entityId),
      'operation': serializer.toJson<String>(operation),
      'payload': serializer.toJson<String>(payload),
      'createdAt': serializer.toJson<DateTime>(createdAt),
      'retryCount': serializer.toJson<int>(retryCount),
      'lastError': serializer.toJson<String?>(lastError),
      'synced': serializer.toJson<bool>(synced),
      'syncedAt': serializer.toJson<DateTime?>(syncedAt),
    };
  }

  SyncQueueData copyWith({
    int? id,
    String? entityType,
    int? entityId,
    String? operation,
    String? payload,
    DateTime? createdAt,
    int? retryCount,
    Value<String?> lastError = const Value.absent(),
    bool? synced,
    Value<DateTime?> syncedAt = const Value.absent(),
  }) => SyncQueueData(
    id: id ?? this.id,
    entityType: entityType ?? this.entityType,
    entityId: entityId ?? this.entityId,
    operation: operation ?? this.operation,
    payload: payload ?? this.payload,
    createdAt: createdAt ?? this.createdAt,
    retryCount: retryCount ?? this.retryCount,
    lastError: lastError.present ? lastError.value : this.lastError,
    synced: synced ?? this.synced,
    syncedAt: syncedAt.present ? syncedAt.value : this.syncedAt,
  );
  SyncQueueData copyWithCompanion(SyncQueueCompanion data) {
    return SyncQueueData(
      id: data.id.present ? data.id.value : this.id,
      entityType: data.entityType.present
          ? data.entityType.value
          : this.entityType,
      entityId: data.entityId.present ? data.entityId.value : this.entityId,
      operation: data.operation.present ? data.operation.value : this.operation,
      payload: data.payload.present ? data.payload.value : this.payload,
      createdAt: data.createdAt.present ? data.createdAt.value : this.createdAt,
      retryCount: data.retryCount.present
          ? data.retryCount.value
          : this.retryCount,
      lastError: data.lastError.present ? data.lastError.value : this.lastError,
      synced: data.synced.present ? data.synced.value : this.synced,
      syncedAt: data.syncedAt.present ? data.syncedAt.value : this.syncedAt,
    );
  }

  @override
  String toString() {
    return (StringBuffer('SyncQueueData(')
          ..write('id: $id, ')
          ..write('entityType: $entityType, ')
          ..write('entityId: $entityId, ')
          ..write('operation: $operation, ')
          ..write('payload: $payload, ')
          ..write('createdAt: $createdAt, ')
          ..write('retryCount: $retryCount, ')
          ..write('lastError: $lastError, ')
          ..write('synced: $synced, ')
          ..write('syncedAt: $syncedAt')
          ..write(')'))
        .toString();
  }

  @override
  int get hashCode => Object.hash(
    id,
    entityType,
    entityId,
    operation,
    payload,
    createdAt,
    retryCount,
    lastError,
    synced,
    syncedAt,
  );
  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      (other is SyncQueueData &&
          other.id == this.id &&
          other.entityType == this.entityType &&
          other.entityId == this.entityId &&
          other.operation == this.operation &&
          other.payload == this.payload &&
          other.createdAt == this.createdAt &&
          other.retryCount == this.retryCount &&
          other.lastError == this.lastError &&
          other.synced == this.synced &&
          other.syncedAt == this.syncedAt);
}

class SyncQueueCompanion extends UpdateCompanion<SyncQueueData> {
  final Value<int> id;
  final Value<String> entityType;
  final Value<int> entityId;
  final Value<String> operation;
  final Value<String> payload;
  final Value<DateTime> createdAt;
  final Value<int> retryCount;
  final Value<String?> lastError;
  final Value<bool> synced;
  final Value<DateTime?> syncedAt;
  const SyncQueueCompanion({
    this.id = const Value.absent(),
    this.entityType = const Value.absent(),
    this.entityId = const Value.absent(),
    this.operation = const Value.absent(),
    this.payload = const Value.absent(),
    this.createdAt = const Value.absent(),
    this.retryCount = const Value.absent(),
    this.lastError = const Value.absent(),
    this.synced = const Value.absent(),
    this.syncedAt = const Value.absent(),
  });
  SyncQueueCompanion.insert({
    this.id = const Value.absent(),
    required String entityType,
    required int entityId,
    required String operation,
    required String payload,
    required DateTime createdAt,
    this.retryCount = const Value.absent(),
    this.lastError = const Value.absent(),
    this.synced = const Value.absent(),
    this.syncedAt = const Value.absent(),
  }) : entityType = Value(entityType),
       entityId = Value(entityId),
       operation = Value(operation),
       payload = Value(payload),
       createdAt = Value(createdAt);
  static Insertable<SyncQueueData> custom({
    Expression<int>? id,
    Expression<String>? entityType,
    Expression<int>? entityId,
    Expression<String>? operation,
    Expression<String>? payload,
    Expression<DateTime>? createdAt,
    Expression<int>? retryCount,
    Expression<String>? lastError,
    Expression<bool>? synced,
    Expression<DateTime>? syncedAt,
  }) {
    return RawValuesInsertable({
      if (id != null) 'id': id,
      if (entityType != null) 'entity_type': entityType,
      if (entityId != null) 'entity_id': entityId,
      if (operation != null) 'operation': operation,
      if (payload != null) 'payload': payload,
      if (createdAt != null) 'created_at': createdAt,
      if (retryCount != null) 'retry_count': retryCount,
      if (lastError != null) 'last_error': lastError,
      if (synced != null) 'synced': synced,
      if (syncedAt != null) 'synced_at': syncedAt,
    });
  }

  SyncQueueCompanion copyWith({
    Value<int>? id,
    Value<String>? entityType,
    Value<int>? entityId,
    Value<String>? operation,
    Value<String>? payload,
    Value<DateTime>? createdAt,
    Value<int>? retryCount,
    Value<String?>? lastError,
    Value<bool>? synced,
    Value<DateTime?>? syncedAt,
  }) {
    return SyncQueueCompanion(
      id: id ?? this.id,
      entityType: entityType ?? this.entityType,
      entityId: entityId ?? this.entityId,
      operation: operation ?? this.operation,
      payload: payload ?? this.payload,
      createdAt: createdAt ?? this.createdAt,
      retryCount: retryCount ?? this.retryCount,
      lastError: lastError ?? this.lastError,
      synced: synced ?? this.synced,
      syncedAt: syncedAt ?? this.syncedAt,
    );
  }

  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    if (id.present) {
      map['id'] = Variable<int>(id.value);
    }
    if (entityType.present) {
      map['entity_type'] = Variable<String>(entityType.value);
    }
    if (entityId.present) {
      map['entity_id'] = Variable<int>(entityId.value);
    }
    if (operation.present) {
      map['operation'] = Variable<String>(operation.value);
    }
    if (payload.present) {
      map['payload'] = Variable<String>(payload.value);
    }
    if (createdAt.present) {
      map['created_at'] = Variable<DateTime>(createdAt.value);
    }
    if (retryCount.present) {
      map['retry_count'] = Variable<int>(retryCount.value);
    }
    if (lastError.present) {
      map['last_error'] = Variable<String>(lastError.value);
    }
    if (synced.present) {
      map['synced'] = Variable<bool>(synced.value);
    }
    if (syncedAt.present) {
      map['synced_at'] = Variable<DateTime>(syncedAt.value);
    }
    return map;
  }

  @override
  String toString() {
    return (StringBuffer('SyncQueueCompanion(')
          ..write('id: $id, ')
          ..write('entityType: $entityType, ')
          ..write('entityId: $entityId, ')
          ..write('operation: $operation, ')
          ..write('payload: $payload, ')
          ..write('createdAt: $createdAt, ')
          ..write('retryCount: $retryCount, ')
          ..write('lastError: $lastError, ')
          ..write('synced: $synced, ')
          ..write('syncedAt: $syncedAt')
          ..write(')'))
        .toString();
  }
}

abstract class _$AppDatabase extends GeneratedDatabase {
  _$AppDatabase(QueryExecutor e) : super(e);
  $AppDatabaseManager get managers => $AppDatabaseManager(this);
  late final $PeopleTable people = $PeopleTable(this);
  late final $EmployeesTable employees = $EmployeesTable(this);
  late final $AppConfigTable appConfig = $AppConfigTable(this);
  late final $ItemsTable items = $ItemsTable(this);
  late final $ItemQuantitiesTable itemQuantities = $ItemQuantitiesTable(this);
  late final $StockLocationsTable stockLocations = $StockLocationsTable(this);
  late final $EmployeeLocationPermissionsTable employeeLocationPermissions =
      $EmployeeLocationPermissionsTable(this);
  late final $SalesTable sales = $SalesTable(this);
  late final $SaleItemsTable saleItems = $SaleItemsTable(this);
  late final $SalesPaymentsTable salesPayments = $SalesPaymentsTable(this);
  late final $SyncQueueTable syncQueue = $SyncQueueTable(this);
  @override
  Iterable<TableInfo<Table, Object?>> get allTables =>
      allSchemaEntities.whereType<TableInfo<Table, Object?>>();
  @override
  List<DatabaseSchemaEntity> get allSchemaEntities => [
    people,
    employees,
    appConfig,
    items,
    itemQuantities,
    stockLocations,
    employeeLocationPermissions,
    sales,
    saleItems,
    salesPayments,
    syncQueue,
  ];
}

typedef $$PeopleTableCreateCompanionBuilder =
    PeopleCompanion Function({
      Value<int> personId,
      required String firstName,
      required String lastName,
      Value<int?> gender,
      required String phoneNumber,
      required String email,
      required String address1,
      required String address2,
      required String city,
      required String state,
      required String zip,
      required String country,
      required String comments,
    });
typedef $$PeopleTableUpdateCompanionBuilder =
    PeopleCompanion Function({
      Value<int> personId,
      Value<String> firstName,
      Value<String> lastName,
      Value<int?> gender,
      Value<String> phoneNumber,
      Value<String> email,
      Value<String> address1,
      Value<String> address2,
      Value<String> city,
      Value<String> state,
      Value<String> zip,
      Value<String> country,
      Value<String> comments,
    });

class $$PeopleTableFilterComposer
    extends Composer<_$AppDatabase, $PeopleTable> {
  $$PeopleTableFilterComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnFilters<int> get personId => $composableBuilder(
    column: $table.personId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get firstName => $composableBuilder(
    column: $table.firstName,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get lastName => $composableBuilder(
    column: $table.lastName,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get gender => $composableBuilder(
    column: $table.gender,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get phoneNumber => $composableBuilder(
    column: $table.phoneNumber,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get email => $composableBuilder(
    column: $table.email,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get address1 => $composableBuilder(
    column: $table.address1,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get address2 => $composableBuilder(
    column: $table.address2,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get city => $composableBuilder(
    column: $table.city,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get state => $composableBuilder(
    column: $table.state,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get zip => $composableBuilder(
    column: $table.zip,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get country => $composableBuilder(
    column: $table.country,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get comments => $composableBuilder(
    column: $table.comments,
    builder: (column) => ColumnFilters(column),
  );
}

class $$PeopleTableOrderingComposer
    extends Composer<_$AppDatabase, $PeopleTable> {
  $$PeopleTableOrderingComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnOrderings<int> get personId => $composableBuilder(
    column: $table.personId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get firstName => $composableBuilder(
    column: $table.firstName,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get lastName => $composableBuilder(
    column: $table.lastName,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get gender => $composableBuilder(
    column: $table.gender,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get phoneNumber => $composableBuilder(
    column: $table.phoneNumber,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get email => $composableBuilder(
    column: $table.email,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get address1 => $composableBuilder(
    column: $table.address1,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get address2 => $composableBuilder(
    column: $table.address2,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get city => $composableBuilder(
    column: $table.city,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get state => $composableBuilder(
    column: $table.state,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get zip => $composableBuilder(
    column: $table.zip,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get country => $composableBuilder(
    column: $table.country,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get comments => $composableBuilder(
    column: $table.comments,
    builder: (column) => ColumnOrderings(column),
  );
}

class $$PeopleTableAnnotationComposer
    extends Composer<_$AppDatabase, $PeopleTable> {
  $$PeopleTableAnnotationComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  GeneratedColumn<int> get personId =>
      $composableBuilder(column: $table.personId, builder: (column) => column);

  GeneratedColumn<String> get firstName =>
      $composableBuilder(column: $table.firstName, builder: (column) => column);

  GeneratedColumn<String> get lastName =>
      $composableBuilder(column: $table.lastName, builder: (column) => column);

  GeneratedColumn<int> get gender =>
      $composableBuilder(column: $table.gender, builder: (column) => column);

  GeneratedColumn<String> get phoneNumber => $composableBuilder(
    column: $table.phoneNumber,
    builder: (column) => column,
  );

  GeneratedColumn<String> get email =>
      $composableBuilder(column: $table.email, builder: (column) => column);

  GeneratedColumn<String> get address1 =>
      $composableBuilder(column: $table.address1, builder: (column) => column);

  GeneratedColumn<String> get address2 =>
      $composableBuilder(column: $table.address2, builder: (column) => column);

  GeneratedColumn<String> get city =>
      $composableBuilder(column: $table.city, builder: (column) => column);

  GeneratedColumn<String> get state =>
      $composableBuilder(column: $table.state, builder: (column) => column);

  GeneratedColumn<String> get zip =>
      $composableBuilder(column: $table.zip, builder: (column) => column);

  GeneratedColumn<String> get country =>
      $composableBuilder(column: $table.country, builder: (column) => column);

  GeneratedColumn<String> get comments =>
      $composableBuilder(column: $table.comments, builder: (column) => column);
}

class $$PeopleTableTableManager
    extends
        RootTableManager<
          _$AppDatabase,
          $PeopleTable,
          PeopleData,
          $$PeopleTableFilterComposer,
          $$PeopleTableOrderingComposer,
          $$PeopleTableAnnotationComposer,
          $$PeopleTableCreateCompanionBuilder,
          $$PeopleTableUpdateCompanionBuilder,
          (PeopleData, BaseReferences<_$AppDatabase, $PeopleTable, PeopleData>),
          PeopleData,
          PrefetchHooks Function()
        > {
  $$PeopleTableTableManager(_$AppDatabase db, $PeopleTable table)
    : super(
        TableManagerState(
          db: db,
          table: table,
          createFilteringComposer: () =>
              $$PeopleTableFilterComposer($db: db, $table: table),
          createOrderingComposer: () =>
              $$PeopleTableOrderingComposer($db: db, $table: table),
          createComputedFieldComposer: () =>
              $$PeopleTableAnnotationComposer($db: db, $table: table),
          updateCompanionCallback:
              ({
                Value<int> personId = const Value.absent(),
                Value<String> firstName = const Value.absent(),
                Value<String> lastName = const Value.absent(),
                Value<int?> gender = const Value.absent(),
                Value<String> phoneNumber = const Value.absent(),
                Value<String> email = const Value.absent(),
                Value<String> address1 = const Value.absent(),
                Value<String> address2 = const Value.absent(),
                Value<String> city = const Value.absent(),
                Value<String> state = const Value.absent(),
                Value<String> zip = const Value.absent(),
                Value<String> country = const Value.absent(),
                Value<String> comments = const Value.absent(),
              }) => PeopleCompanion(
                personId: personId,
                firstName: firstName,
                lastName: lastName,
                gender: gender,
                phoneNumber: phoneNumber,
                email: email,
                address1: address1,
                address2: address2,
                city: city,
                state: state,
                zip: zip,
                country: country,
                comments: comments,
              ),
          createCompanionCallback:
              ({
                Value<int> personId = const Value.absent(),
                required String firstName,
                required String lastName,
                Value<int?> gender = const Value.absent(),
                required String phoneNumber,
                required String email,
                required String address1,
                required String address2,
                required String city,
                required String state,
                required String zip,
                required String country,
                required String comments,
              }) => PeopleCompanion.insert(
                personId: personId,
                firstName: firstName,
                lastName: lastName,
                gender: gender,
                phoneNumber: phoneNumber,
                email: email,
                address1: address1,
                address2: address2,
                city: city,
                state: state,
                zip: zip,
                country: country,
                comments: comments,
              ),
          withReferenceMapper: (p0) => p0
              .map((e) => (e.readTable(table), BaseReferences(db, table, e)))
              .toList(),
          prefetchHooksCallback: null,
        ),
      );
}

typedef $$PeopleTableProcessedTableManager =
    ProcessedTableManager<
      _$AppDatabase,
      $PeopleTable,
      PeopleData,
      $$PeopleTableFilterComposer,
      $$PeopleTableOrderingComposer,
      $$PeopleTableAnnotationComposer,
      $$PeopleTableCreateCompanionBuilder,
      $$PeopleTableUpdateCompanionBuilder,
      (PeopleData, BaseReferences<_$AppDatabase, $PeopleTable, PeopleData>),
      PeopleData,
      PrefetchHooks Function()
    >;
typedef $$EmployeesTableCreateCompanionBuilder =
    EmployeesCompanion Function({
      Value<int> personId,
      required String username,
      Value<int> deleted,
      Value<String?> language,
      Value<String?> languageCode,
      required String firstName,
      required String lastName,
      required String email,
      Value<bool> synced,
      Value<DateTime?> lastSyncedAt,
    });
typedef $$EmployeesTableUpdateCompanionBuilder =
    EmployeesCompanion Function({
      Value<int> personId,
      Value<String> username,
      Value<int> deleted,
      Value<String?> language,
      Value<String?> languageCode,
      Value<String> firstName,
      Value<String> lastName,
      Value<String> email,
      Value<bool> synced,
      Value<DateTime?> lastSyncedAt,
    });

class $$EmployeesTableFilterComposer
    extends Composer<_$AppDatabase, $EmployeesTable> {
  $$EmployeesTableFilterComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnFilters<int> get personId => $composableBuilder(
    column: $table.personId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get username => $composableBuilder(
    column: $table.username,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get deleted => $composableBuilder(
    column: $table.deleted,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get language => $composableBuilder(
    column: $table.language,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get languageCode => $composableBuilder(
    column: $table.languageCode,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get firstName => $composableBuilder(
    column: $table.firstName,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get lastName => $composableBuilder(
    column: $table.lastName,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get email => $composableBuilder(
    column: $table.email,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<bool> get synced => $composableBuilder(
    column: $table.synced,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<DateTime> get lastSyncedAt => $composableBuilder(
    column: $table.lastSyncedAt,
    builder: (column) => ColumnFilters(column),
  );
}

class $$EmployeesTableOrderingComposer
    extends Composer<_$AppDatabase, $EmployeesTable> {
  $$EmployeesTableOrderingComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnOrderings<int> get personId => $composableBuilder(
    column: $table.personId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get username => $composableBuilder(
    column: $table.username,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get deleted => $composableBuilder(
    column: $table.deleted,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get language => $composableBuilder(
    column: $table.language,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get languageCode => $composableBuilder(
    column: $table.languageCode,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get firstName => $composableBuilder(
    column: $table.firstName,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get lastName => $composableBuilder(
    column: $table.lastName,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get email => $composableBuilder(
    column: $table.email,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<bool> get synced => $composableBuilder(
    column: $table.synced,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<DateTime> get lastSyncedAt => $composableBuilder(
    column: $table.lastSyncedAt,
    builder: (column) => ColumnOrderings(column),
  );
}

class $$EmployeesTableAnnotationComposer
    extends Composer<_$AppDatabase, $EmployeesTable> {
  $$EmployeesTableAnnotationComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  GeneratedColumn<int> get personId =>
      $composableBuilder(column: $table.personId, builder: (column) => column);

  GeneratedColumn<String> get username =>
      $composableBuilder(column: $table.username, builder: (column) => column);

  GeneratedColumn<int> get deleted =>
      $composableBuilder(column: $table.deleted, builder: (column) => column);

  GeneratedColumn<String> get language =>
      $composableBuilder(column: $table.language, builder: (column) => column);

  GeneratedColumn<String> get languageCode => $composableBuilder(
    column: $table.languageCode,
    builder: (column) => column,
  );

  GeneratedColumn<String> get firstName =>
      $composableBuilder(column: $table.firstName, builder: (column) => column);

  GeneratedColumn<String> get lastName =>
      $composableBuilder(column: $table.lastName, builder: (column) => column);

  GeneratedColumn<String> get email =>
      $composableBuilder(column: $table.email, builder: (column) => column);

  GeneratedColumn<bool> get synced =>
      $composableBuilder(column: $table.synced, builder: (column) => column);

  GeneratedColumn<DateTime> get lastSyncedAt => $composableBuilder(
    column: $table.lastSyncedAt,
    builder: (column) => column,
  );
}

class $$EmployeesTableTableManager
    extends
        RootTableManager<
          _$AppDatabase,
          $EmployeesTable,
          Employee,
          $$EmployeesTableFilterComposer,
          $$EmployeesTableOrderingComposer,
          $$EmployeesTableAnnotationComposer,
          $$EmployeesTableCreateCompanionBuilder,
          $$EmployeesTableUpdateCompanionBuilder,
          (Employee, BaseReferences<_$AppDatabase, $EmployeesTable, Employee>),
          Employee,
          PrefetchHooks Function()
        > {
  $$EmployeesTableTableManager(_$AppDatabase db, $EmployeesTable table)
    : super(
        TableManagerState(
          db: db,
          table: table,
          createFilteringComposer: () =>
              $$EmployeesTableFilterComposer($db: db, $table: table),
          createOrderingComposer: () =>
              $$EmployeesTableOrderingComposer($db: db, $table: table),
          createComputedFieldComposer: () =>
              $$EmployeesTableAnnotationComposer($db: db, $table: table),
          updateCompanionCallback:
              ({
                Value<int> personId = const Value.absent(),
                Value<String> username = const Value.absent(),
                Value<int> deleted = const Value.absent(),
                Value<String?> language = const Value.absent(),
                Value<String?> languageCode = const Value.absent(),
                Value<String> firstName = const Value.absent(),
                Value<String> lastName = const Value.absent(),
                Value<String> email = const Value.absent(),
                Value<bool> synced = const Value.absent(),
                Value<DateTime?> lastSyncedAt = const Value.absent(),
              }) => EmployeesCompanion(
                personId: personId,
                username: username,
                deleted: deleted,
                language: language,
                languageCode: languageCode,
                firstName: firstName,
                lastName: lastName,
                email: email,
                synced: synced,
                lastSyncedAt: lastSyncedAt,
              ),
          createCompanionCallback:
              ({
                Value<int> personId = const Value.absent(),
                required String username,
                Value<int> deleted = const Value.absent(),
                Value<String?> language = const Value.absent(),
                Value<String?> languageCode = const Value.absent(),
                required String firstName,
                required String lastName,
                required String email,
                Value<bool> synced = const Value.absent(),
                Value<DateTime?> lastSyncedAt = const Value.absent(),
              }) => EmployeesCompanion.insert(
                personId: personId,
                username: username,
                deleted: deleted,
                language: language,
                languageCode: languageCode,
                firstName: firstName,
                lastName: lastName,
                email: email,
                synced: synced,
                lastSyncedAt: lastSyncedAt,
              ),
          withReferenceMapper: (p0) => p0
              .map((e) => (e.readTable(table), BaseReferences(db, table, e)))
              .toList(),
          prefetchHooksCallback: null,
        ),
      );
}

typedef $$EmployeesTableProcessedTableManager =
    ProcessedTableManager<
      _$AppDatabase,
      $EmployeesTable,
      Employee,
      $$EmployeesTableFilterComposer,
      $$EmployeesTableOrderingComposer,
      $$EmployeesTableAnnotationComposer,
      $$EmployeesTableCreateCompanionBuilder,
      $$EmployeesTableUpdateCompanionBuilder,
      (Employee, BaseReferences<_$AppDatabase, $EmployeesTable, Employee>),
      Employee,
      PrefetchHooks Function()
    >;
typedef $$AppConfigTableCreateCompanionBuilder =
    AppConfigCompanion Function({
      required String configKey,
      required String configValue,
      Value<DateTime> updatedAt,
      Value<int> rowid,
    });
typedef $$AppConfigTableUpdateCompanionBuilder =
    AppConfigCompanion Function({
      Value<String> configKey,
      Value<String> configValue,
      Value<DateTime> updatedAt,
      Value<int> rowid,
    });

class $$AppConfigTableFilterComposer
    extends Composer<_$AppDatabase, $AppConfigTable> {
  $$AppConfigTableFilterComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnFilters<String> get configKey => $composableBuilder(
    column: $table.configKey,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get configValue => $composableBuilder(
    column: $table.configValue,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<DateTime> get updatedAt => $composableBuilder(
    column: $table.updatedAt,
    builder: (column) => ColumnFilters(column),
  );
}

class $$AppConfigTableOrderingComposer
    extends Composer<_$AppDatabase, $AppConfigTable> {
  $$AppConfigTableOrderingComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnOrderings<String> get configKey => $composableBuilder(
    column: $table.configKey,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get configValue => $composableBuilder(
    column: $table.configValue,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<DateTime> get updatedAt => $composableBuilder(
    column: $table.updatedAt,
    builder: (column) => ColumnOrderings(column),
  );
}

class $$AppConfigTableAnnotationComposer
    extends Composer<_$AppDatabase, $AppConfigTable> {
  $$AppConfigTableAnnotationComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  GeneratedColumn<String> get configKey =>
      $composableBuilder(column: $table.configKey, builder: (column) => column);

  GeneratedColumn<String> get configValue => $composableBuilder(
    column: $table.configValue,
    builder: (column) => column,
  );

  GeneratedColumn<DateTime> get updatedAt =>
      $composableBuilder(column: $table.updatedAt, builder: (column) => column);
}

class $$AppConfigTableTableManager
    extends
        RootTableManager<
          _$AppDatabase,
          $AppConfigTable,
          AppConfigData,
          $$AppConfigTableFilterComposer,
          $$AppConfigTableOrderingComposer,
          $$AppConfigTableAnnotationComposer,
          $$AppConfigTableCreateCompanionBuilder,
          $$AppConfigTableUpdateCompanionBuilder,
          (
            AppConfigData,
            BaseReferences<_$AppDatabase, $AppConfigTable, AppConfigData>,
          ),
          AppConfigData,
          PrefetchHooks Function()
        > {
  $$AppConfigTableTableManager(_$AppDatabase db, $AppConfigTable table)
    : super(
        TableManagerState(
          db: db,
          table: table,
          createFilteringComposer: () =>
              $$AppConfigTableFilterComposer($db: db, $table: table),
          createOrderingComposer: () =>
              $$AppConfigTableOrderingComposer($db: db, $table: table),
          createComputedFieldComposer: () =>
              $$AppConfigTableAnnotationComposer($db: db, $table: table),
          updateCompanionCallback:
              ({
                Value<String> configKey = const Value.absent(),
                Value<String> configValue = const Value.absent(),
                Value<DateTime> updatedAt = const Value.absent(),
                Value<int> rowid = const Value.absent(),
              }) => AppConfigCompanion(
                configKey: configKey,
                configValue: configValue,
                updatedAt: updatedAt,
                rowid: rowid,
              ),
          createCompanionCallback:
              ({
                required String configKey,
                required String configValue,
                Value<DateTime> updatedAt = const Value.absent(),
                Value<int> rowid = const Value.absent(),
              }) => AppConfigCompanion.insert(
                configKey: configKey,
                configValue: configValue,
                updatedAt: updatedAt,
                rowid: rowid,
              ),
          withReferenceMapper: (p0) => p0
              .map((e) => (e.readTable(table), BaseReferences(db, table, e)))
              .toList(),
          prefetchHooksCallback: null,
        ),
      );
}

typedef $$AppConfigTableProcessedTableManager =
    ProcessedTableManager<
      _$AppDatabase,
      $AppConfigTable,
      AppConfigData,
      $$AppConfigTableFilterComposer,
      $$AppConfigTableOrderingComposer,
      $$AppConfigTableAnnotationComposer,
      $$AppConfigTableCreateCompanionBuilder,
      $$AppConfigTableUpdateCompanionBuilder,
      (
        AppConfigData,
        BaseReferences<_$AppDatabase, $AppConfigTable, AppConfigData>,
      ),
      AppConfigData,
      PrefetchHooks Function()
    >;
typedef $$ItemsTableCreateCompanionBuilder =
    ItemsCompanion Function({
      Value<int> itemId,
      required String name,
      required String category,
      Value<int?> supplierId,
      Value<String?> itemNumber,
      required String description,
      required double costPrice,
      required double unitPrice,
      Value<double> reorderLevel,
      Value<double> receivingQuantity,
      Value<String?> picFilename,
      Value<bool> allowAltDescription,
      Value<bool> isSerialized,
      Value<int> stockType,
      Value<int> itemType,
      Value<bool> deleted,
      Value<bool> allowBooking,
      Value<int> bookingSlotDuration,
      Value<int> maxCapacityPerSlot,
      Value<int?> taxCategoryId,
      Value<double> qtyPerPack,
      Value<String?> packName,
      Value<int?> lowSellItemId,
      Value<String> hsnCode,
      Value<DateTime?> lastSyncedAt,
    });
typedef $$ItemsTableUpdateCompanionBuilder =
    ItemsCompanion Function({
      Value<int> itemId,
      Value<String> name,
      Value<String> category,
      Value<int?> supplierId,
      Value<String?> itemNumber,
      Value<String> description,
      Value<double> costPrice,
      Value<double> unitPrice,
      Value<double> reorderLevel,
      Value<double> receivingQuantity,
      Value<String?> picFilename,
      Value<bool> allowAltDescription,
      Value<bool> isSerialized,
      Value<int> stockType,
      Value<int> itemType,
      Value<bool> deleted,
      Value<bool> allowBooking,
      Value<int> bookingSlotDuration,
      Value<int> maxCapacityPerSlot,
      Value<int?> taxCategoryId,
      Value<double> qtyPerPack,
      Value<String?> packName,
      Value<int?> lowSellItemId,
      Value<String> hsnCode,
      Value<DateTime?> lastSyncedAt,
    });

class $$ItemsTableFilterComposer extends Composer<_$AppDatabase, $ItemsTable> {
  $$ItemsTableFilterComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnFilters<int> get itemId => $composableBuilder(
    column: $table.itemId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get name => $composableBuilder(
    column: $table.name,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get category => $composableBuilder(
    column: $table.category,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get supplierId => $composableBuilder(
    column: $table.supplierId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get itemNumber => $composableBuilder(
    column: $table.itemNumber,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get description => $composableBuilder(
    column: $table.description,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<double> get costPrice => $composableBuilder(
    column: $table.costPrice,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<double> get unitPrice => $composableBuilder(
    column: $table.unitPrice,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<double> get reorderLevel => $composableBuilder(
    column: $table.reorderLevel,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<double> get receivingQuantity => $composableBuilder(
    column: $table.receivingQuantity,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get picFilename => $composableBuilder(
    column: $table.picFilename,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<bool> get allowAltDescription => $composableBuilder(
    column: $table.allowAltDescription,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<bool> get isSerialized => $composableBuilder(
    column: $table.isSerialized,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get stockType => $composableBuilder(
    column: $table.stockType,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get itemType => $composableBuilder(
    column: $table.itemType,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<bool> get deleted => $composableBuilder(
    column: $table.deleted,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<bool> get allowBooking => $composableBuilder(
    column: $table.allowBooking,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get bookingSlotDuration => $composableBuilder(
    column: $table.bookingSlotDuration,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get maxCapacityPerSlot => $composableBuilder(
    column: $table.maxCapacityPerSlot,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get taxCategoryId => $composableBuilder(
    column: $table.taxCategoryId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<double> get qtyPerPack => $composableBuilder(
    column: $table.qtyPerPack,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get packName => $composableBuilder(
    column: $table.packName,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get lowSellItemId => $composableBuilder(
    column: $table.lowSellItemId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get hsnCode => $composableBuilder(
    column: $table.hsnCode,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<DateTime> get lastSyncedAt => $composableBuilder(
    column: $table.lastSyncedAt,
    builder: (column) => ColumnFilters(column),
  );
}

class $$ItemsTableOrderingComposer
    extends Composer<_$AppDatabase, $ItemsTable> {
  $$ItemsTableOrderingComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnOrderings<int> get itemId => $composableBuilder(
    column: $table.itemId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get name => $composableBuilder(
    column: $table.name,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get category => $composableBuilder(
    column: $table.category,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get supplierId => $composableBuilder(
    column: $table.supplierId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get itemNumber => $composableBuilder(
    column: $table.itemNumber,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get description => $composableBuilder(
    column: $table.description,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<double> get costPrice => $composableBuilder(
    column: $table.costPrice,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<double> get unitPrice => $composableBuilder(
    column: $table.unitPrice,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<double> get reorderLevel => $composableBuilder(
    column: $table.reorderLevel,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<double> get receivingQuantity => $composableBuilder(
    column: $table.receivingQuantity,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get picFilename => $composableBuilder(
    column: $table.picFilename,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<bool> get allowAltDescription => $composableBuilder(
    column: $table.allowAltDescription,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<bool> get isSerialized => $composableBuilder(
    column: $table.isSerialized,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get stockType => $composableBuilder(
    column: $table.stockType,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get itemType => $composableBuilder(
    column: $table.itemType,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<bool> get deleted => $composableBuilder(
    column: $table.deleted,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<bool> get allowBooking => $composableBuilder(
    column: $table.allowBooking,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get bookingSlotDuration => $composableBuilder(
    column: $table.bookingSlotDuration,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get maxCapacityPerSlot => $composableBuilder(
    column: $table.maxCapacityPerSlot,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get taxCategoryId => $composableBuilder(
    column: $table.taxCategoryId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<double> get qtyPerPack => $composableBuilder(
    column: $table.qtyPerPack,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get packName => $composableBuilder(
    column: $table.packName,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get lowSellItemId => $composableBuilder(
    column: $table.lowSellItemId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get hsnCode => $composableBuilder(
    column: $table.hsnCode,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<DateTime> get lastSyncedAt => $composableBuilder(
    column: $table.lastSyncedAt,
    builder: (column) => ColumnOrderings(column),
  );
}

class $$ItemsTableAnnotationComposer
    extends Composer<_$AppDatabase, $ItemsTable> {
  $$ItemsTableAnnotationComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  GeneratedColumn<int> get itemId =>
      $composableBuilder(column: $table.itemId, builder: (column) => column);

  GeneratedColumn<String> get name =>
      $composableBuilder(column: $table.name, builder: (column) => column);

  GeneratedColumn<String> get category =>
      $composableBuilder(column: $table.category, builder: (column) => column);

  GeneratedColumn<int> get supplierId => $composableBuilder(
    column: $table.supplierId,
    builder: (column) => column,
  );

  GeneratedColumn<String> get itemNumber => $composableBuilder(
    column: $table.itemNumber,
    builder: (column) => column,
  );

  GeneratedColumn<String> get description => $composableBuilder(
    column: $table.description,
    builder: (column) => column,
  );

  GeneratedColumn<double> get costPrice =>
      $composableBuilder(column: $table.costPrice, builder: (column) => column);

  GeneratedColumn<double> get unitPrice =>
      $composableBuilder(column: $table.unitPrice, builder: (column) => column);

  GeneratedColumn<double> get reorderLevel => $composableBuilder(
    column: $table.reorderLevel,
    builder: (column) => column,
  );

  GeneratedColumn<double> get receivingQuantity => $composableBuilder(
    column: $table.receivingQuantity,
    builder: (column) => column,
  );

  GeneratedColumn<String> get picFilename => $composableBuilder(
    column: $table.picFilename,
    builder: (column) => column,
  );

  GeneratedColumn<bool> get allowAltDescription => $composableBuilder(
    column: $table.allowAltDescription,
    builder: (column) => column,
  );

  GeneratedColumn<bool> get isSerialized => $composableBuilder(
    column: $table.isSerialized,
    builder: (column) => column,
  );

  GeneratedColumn<int> get stockType =>
      $composableBuilder(column: $table.stockType, builder: (column) => column);

  GeneratedColumn<int> get itemType =>
      $composableBuilder(column: $table.itemType, builder: (column) => column);

  GeneratedColumn<bool> get deleted =>
      $composableBuilder(column: $table.deleted, builder: (column) => column);

  GeneratedColumn<bool> get allowBooking => $composableBuilder(
    column: $table.allowBooking,
    builder: (column) => column,
  );

  GeneratedColumn<int> get bookingSlotDuration => $composableBuilder(
    column: $table.bookingSlotDuration,
    builder: (column) => column,
  );

  GeneratedColumn<int> get maxCapacityPerSlot => $composableBuilder(
    column: $table.maxCapacityPerSlot,
    builder: (column) => column,
  );

  GeneratedColumn<int> get taxCategoryId => $composableBuilder(
    column: $table.taxCategoryId,
    builder: (column) => column,
  );

  GeneratedColumn<double> get qtyPerPack => $composableBuilder(
    column: $table.qtyPerPack,
    builder: (column) => column,
  );

  GeneratedColumn<String> get packName =>
      $composableBuilder(column: $table.packName, builder: (column) => column);

  GeneratedColumn<int> get lowSellItemId => $composableBuilder(
    column: $table.lowSellItemId,
    builder: (column) => column,
  );

  GeneratedColumn<String> get hsnCode =>
      $composableBuilder(column: $table.hsnCode, builder: (column) => column);

  GeneratedColumn<DateTime> get lastSyncedAt => $composableBuilder(
    column: $table.lastSyncedAt,
    builder: (column) => column,
  );
}

class $$ItemsTableTableManager
    extends
        RootTableManager<
          _$AppDatabase,
          $ItemsTable,
          ItemEntity,
          $$ItemsTableFilterComposer,
          $$ItemsTableOrderingComposer,
          $$ItemsTableAnnotationComposer,
          $$ItemsTableCreateCompanionBuilder,
          $$ItemsTableUpdateCompanionBuilder,
          (ItemEntity, BaseReferences<_$AppDatabase, $ItemsTable, ItemEntity>),
          ItemEntity,
          PrefetchHooks Function()
        > {
  $$ItemsTableTableManager(_$AppDatabase db, $ItemsTable table)
    : super(
        TableManagerState(
          db: db,
          table: table,
          createFilteringComposer: () =>
              $$ItemsTableFilterComposer($db: db, $table: table),
          createOrderingComposer: () =>
              $$ItemsTableOrderingComposer($db: db, $table: table),
          createComputedFieldComposer: () =>
              $$ItemsTableAnnotationComposer($db: db, $table: table),
          updateCompanionCallback:
              ({
                Value<int> itemId = const Value.absent(),
                Value<String> name = const Value.absent(),
                Value<String> category = const Value.absent(),
                Value<int?> supplierId = const Value.absent(),
                Value<String?> itemNumber = const Value.absent(),
                Value<String> description = const Value.absent(),
                Value<double> costPrice = const Value.absent(),
                Value<double> unitPrice = const Value.absent(),
                Value<double> reorderLevel = const Value.absent(),
                Value<double> receivingQuantity = const Value.absent(),
                Value<String?> picFilename = const Value.absent(),
                Value<bool> allowAltDescription = const Value.absent(),
                Value<bool> isSerialized = const Value.absent(),
                Value<int> stockType = const Value.absent(),
                Value<int> itemType = const Value.absent(),
                Value<bool> deleted = const Value.absent(),
                Value<bool> allowBooking = const Value.absent(),
                Value<int> bookingSlotDuration = const Value.absent(),
                Value<int> maxCapacityPerSlot = const Value.absent(),
                Value<int?> taxCategoryId = const Value.absent(),
                Value<double> qtyPerPack = const Value.absent(),
                Value<String?> packName = const Value.absent(),
                Value<int?> lowSellItemId = const Value.absent(),
                Value<String> hsnCode = const Value.absent(),
                Value<DateTime?> lastSyncedAt = const Value.absent(),
              }) => ItemsCompanion(
                itemId: itemId,
                name: name,
                category: category,
                supplierId: supplierId,
                itemNumber: itemNumber,
                description: description,
                costPrice: costPrice,
                unitPrice: unitPrice,
                reorderLevel: reorderLevel,
                receivingQuantity: receivingQuantity,
                picFilename: picFilename,
                allowAltDescription: allowAltDescription,
                isSerialized: isSerialized,
                stockType: stockType,
                itemType: itemType,
                deleted: deleted,
                allowBooking: allowBooking,
                bookingSlotDuration: bookingSlotDuration,
                maxCapacityPerSlot: maxCapacityPerSlot,
                taxCategoryId: taxCategoryId,
                qtyPerPack: qtyPerPack,
                packName: packName,
                lowSellItemId: lowSellItemId,
                hsnCode: hsnCode,
                lastSyncedAt: lastSyncedAt,
              ),
          createCompanionCallback:
              ({
                Value<int> itemId = const Value.absent(),
                required String name,
                required String category,
                Value<int?> supplierId = const Value.absent(),
                Value<String?> itemNumber = const Value.absent(),
                required String description,
                required double costPrice,
                required double unitPrice,
                Value<double> reorderLevel = const Value.absent(),
                Value<double> receivingQuantity = const Value.absent(),
                Value<String?> picFilename = const Value.absent(),
                Value<bool> allowAltDescription = const Value.absent(),
                Value<bool> isSerialized = const Value.absent(),
                Value<int> stockType = const Value.absent(),
                Value<int> itemType = const Value.absent(),
                Value<bool> deleted = const Value.absent(),
                Value<bool> allowBooking = const Value.absent(),
                Value<int> bookingSlotDuration = const Value.absent(),
                Value<int> maxCapacityPerSlot = const Value.absent(),
                Value<int?> taxCategoryId = const Value.absent(),
                Value<double> qtyPerPack = const Value.absent(),
                Value<String?> packName = const Value.absent(),
                Value<int?> lowSellItemId = const Value.absent(),
                Value<String> hsnCode = const Value.absent(),
                Value<DateTime?> lastSyncedAt = const Value.absent(),
              }) => ItemsCompanion.insert(
                itemId: itemId,
                name: name,
                category: category,
                supplierId: supplierId,
                itemNumber: itemNumber,
                description: description,
                costPrice: costPrice,
                unitPrice: unitPrice,
                reorderLevel: reorderLevel,
                receivingQuantity: receivingQuantity,
                picFilename: picFilename,
                allowAltDescription: allowAltDescription,
                isSerialized: isSerialized,
                stockType: stockType,
                itemType: itemType,
                deleted: deleted,
                allowBooking: allowBooking,
                bookingSlotDuration: bookingSlotDuration,
                maxCapacityPerSlot: maxCapacityPerSlot,
                taxCategoryId: taxCategoryId,
                qtyPerPack: qtyPerPack,
                packName: packName,
                lowSellItemId: lowSellItemId,
                hsnCode: hsnCode,
                lastSyncedAt: lastSyncedAt,
              ),
          withReferenceMapper: (p0) => p0
              .map((e) => (e.readTable(table), BaseReferences(db, table, e)))
              .toList(),
          prefetchHooksCallback: null,
        ),
      );
}

typedef $$ItemsTableProcessedTableManager =
    ProcessedTableManager<
      _$AppDatabase,
      $ItemsTable,
      ItemEntity,
      $$ItemsTableFilterComposer,
      $$ItemsTableOrderingComposer,
      $$ItemsTableAnnotationComposer,
      $$ItemsTableCreateCompanionBuilder,
      $$ItemsTableUpdateCompanionBuilder,
      (ItemEntity, BaseReferences<_$AppDatabase, $ItemsTable, ItemEntity>),
      ItemEntity,
      PrefetchHooks Function()
    >;
typedef $$ItemQuantitiesTableCreateCompanionBuilder =
    ItemQuantitiesCompanion Function({
      required int itemId,
      required int locationId,
      Value<double> quantity,
      Value<DateTime?> lastSyncedAt,
      Value<int> rowid,
    });
typedef $$ItemQuantitiesTableUpdateCompanionBuilder =
    ItemQuantitiesCompanion Function({
      Value<int> itemId,
      Value<int> locationId,
      Value<double> quantity,
      Value<DateTime?> lastSyncedAt,
      Value<int> rowid,
    });

class $$ItemQuantitiesTableFilterComposer
    extends Composer<_$AppDatabase, $ItemQuantitiesTable> {
  $$ItemQuantitiesTableFilterComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnFilters<int> get itemId => $composableBuilder(
    column: $table.itemId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get locationId => $composableBuilder(
    column: $table.locationId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<double> get quantity => $composableBuilder(
    column: $table.quantity,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<DateTime> get lastSyncedAt => $composableBuilder(
    column: $table.lastSyncedAt,
    builder: (column) => ColumnFilters(column),
  );
}

class $$ItemQuantitiesTableOrderingComposer
    extends Composer<_$AppDatabase, $ItemQuantitiesTable> {
  $$ItemQuantitiesTableOrderingComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnOrderings<int> get itemId => $composableBuilder(
    column: $table.itemId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get locationId => $composableBuilder(
    column: $table.locationId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<double> get quantity => $composableBuilder(
    column: $table.quantity,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<DateTime> get lastSyncedAt => $composableBuilder(
    column: $table.lastSyncedAt,
    builder: (column) => ColumnOrderings(column),
  );
}

class $$ItemQuantitiesTableAnnotationComposer
    extends Composer<_$AppDatabase, $ItemQuantitiesTable> {
  $$ItemQuantitiesTableAnnotationComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  GeneratedColumn<int> get itemId =>
      $composableBuilder(column: $table.itemId, builder: (column) => column);

  GeneratedColumn<int> get locationId => $composableBuilder(
    column: $table.locationId,
    builder: (column) => column,
  );

  GeneratedColumn<double> get quantity =>
      $composableBuilder(column: $table.quantity, builder: (column) => column);

  GeneratedColumn<DateTime> get lastSyncedAt => $composableBuilder(
    column: $table.lastSyncedAt,
    builder: (column) => column,
  );
}

class $$ItemQuantitiesTableTableManager
    extends
        RootTableManager<
          _$AppDatabase,
          $ItemQuantitiesTable,
          ItemQuantityEntity,
          $$ItemQuantitiesTableFilterComposer,
          $$ItemQuantitiesTableOrderingComposer,
          $$ItemQuantitiesTableAnnotationComposer,
          $$ItemQuantitiesTableCreateCompanionBuilder,
          $$ItemQuantitiesTableUpdateCompanionBuilder,
          (
            ItemQuantityEntity,
            BaseReferences<
              _$AppDatabase,
              $ItemQuantitiesTable,
              ItemQuantityEntity
            >,
          ),
          ItemQuantityEntity,
          PrefetchHooks Function()
        > {
  $$ItemQuantitiesTableTableManager(
    _$AppDatabase db,
    $ItemQuantitiesTable table,
  ) : super(
        TableManagerState(
          db: db,
          table: table,
          createFilteringComposer: () =>
              $$ItemQuantitiesTableFilterComposer($db: db, $table: table),
          createOrderingComposer: () =>
              $$ItemQuantitiesTableOrderingComposer($db: db, $table: table),
          createComputedFieldComposer: () =>
              $$ItemQuantitiesTableAnnotationComposer($db: db, $table: table),
          updateCompanionCallback:
              ({
                Value<int> itemId = const Value.absent(),
                Value<int> locationId = const Value.absent(),
                Value<double> quantity = const Value.absent(),
                Value<DateTime?> lastSyncedAt = const Value.absent(),
                Value<int> rowid = const Value.absent(),
              }) => ItemQuantitiesCompanion(
                itemId: itemId,
                locationId: locationId,
                quantity: quantity,
                lastSyncedAt: lastSyncedAt,
                rowid: rowid,
              ),
          createCompanionCallback:
              ({
                required int itemId,
                required int locationId,
                Value<double> quantity = const Value.absent(),
                Value<DateTime?> lastSyncedAt = const Value.absent(),
                Value<int> rowid = const Value.absent(),
              }) => ItemQuantitiesCompanion.insert(
                itemId: itemId,
                locationId: locationId,
                quantity: quantity,
                lastSyncedAt: lastSyncedAt,
                rowid: rowid,
              ),
          withReferenceMapper: (p0) => p0
              .map((e) => (e.readTable(table), BaseReferences(db, table, e)))
              .toList(),
          prefetchHooksCallback: null,
        ),
      );
}

typedef $$ItemQuantitiesTableProcessedTableManager =
    ProcessedTableManager<
      _$AppDatabase,
      $ItemQuantitiesTable,
      ItemQuantityEntity,
      $$ItemQuantitiesTableFilterComposer,
      $$ItemQuantitiesTableOrderingComposer,
      $$ItemQuantitiesTableAnnotationComposer,
      $$ItemQuantitiesTableCreateCompanionBuilder,
      $$ItemQuantitiesTableUpdateCompanionBuilder,
      (
        ItemQuantityEntity,
        BaseReferences<_$AppDatabase, $ItemQuantitiesTable, ItemQuantityEntity>,
      ),
      ItemQuantityEntity,
      PrefetchHooks Function()
    >;
typedef $$StockLocationsTableCreateCompanionBuilder =
    StockLocationsCompanion Function({
      Value<int> locationId,
      required String locationName,
      Value<bool> deleted,
    });
typedef $$StockLocationsTableUpdateCompanionBuilder =
    StockLocationsCompanion Function({
      Value<int> locationId,
      Value<String> locationName,
      Value<bool> deleted,
    });

class $$StockLocationsTableFilterComposer
    extends Composer<_$AppDatabase, $StockLocationsTable> {
  $$StockLocationsTableFilterComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnFilters<int> get locationId => $composableBuilder(
    column: $table.locationId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get locationName => $composableBuilder(
    column: $table.locationName,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<bool> get deleted => $composableBuilder(
    column: $table.deleted,
    builder: (column) => ColumnFilters(column),
  );
}

class $$StockLocationsTableOrderingComposer
    extends Composer<_$AppDatabase, $StockLocationsTable> {
  $$StockLocationsTableOrderingComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnOrderings<int> get locationId => $composableBuilder(
    column: $table.locationId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get locationName => $composableBuilder(
    column: $table.locationName,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<bool> get deleted => $composableBuilder(
    column: $table.deleted,
    builder: (column) => ColumnOrderings(column),
  );
}

class $$StockLocationsTableAnnotationComposer
    extends Composer<_$AppDatabase, $StockLocationsTable> {
  $$StockLocationsTableAnnotationComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  GeneratedColumn<int> get locationId => $composableBuilder(
    column: $table.locationId,
    builder: (column) => column,
  );

  GeneratedColumn<String> get locationName => $composableBuilder(
    column: $table.locationName,
    builder: (column) => column,
  );

  GeneratedColumn<bool> get deleted =>
      $composableBuilder(column: $table.deleted, builder: (column) => column);
}

class $$StockLocationsTableTableManager
    extends
        RootTableManager<
          _$AppDatabase,
          $StockLocationsTable,
          StockLocation,
          $$StockLocationsTableFilterComposer,
          $$StockLocationsTableOrderingComposer,
          $$StockLocationsTableAnnotationComposer,
          $$StockLocationsTableCreateCompanionBuilder,
          $$StockLocationsTableUpdateCompanionBuilder,
          (
            StockLocation,
            BaseReferences<_$AppDatabase, $StockLocationsTable, StockLocation>,
          ),
          StockLocation,
          PrefetchHooks Function()
        > {
  $$StockLocationsTableTableManager(
    _$AppDatabase db,
    $StockLocationsTable table,
  ) : super(
        TableManagerState(
          db: db,
          table: table,
          createFilteringComposer: () =>
              $$StockLocationsTableFilterComposer($db: db, $table: table),
          createOrderingComposer: () =>
              $$StockLocationsTableOrderingComposer($db: db, $table: table),
          createComputedFieldComposer: () =>
              $$StockLocationsTableAnnotationComposer($db: db, $table: table),
          updateCompanionCallback:
              ({
                Value<int> locationId = const Value.absent(),
                Value<String> locationName = const Value.absent(),
                Value<bool> deleted = const Value.absent(),
              }) => StockLocationsCompanion(
                locationId: locationId,
                locationName: locationName,
                deleted: deleted,
              ),
          createCompanionCallback:
              ({
                Value<int> locationId = const Value.absent(),
                required String locationName,
                Value<bool> deleted = const Value.absent(),
              }) => StockLocationsCompanion.insert(
                locationId: locationId,
                locationName: locationName,
                deleted: deleted,
              ),
          withReferenceMapper: (p0) => p0
              .map((e) => (e.readTable(table), BaseReferences(db, table, e)))
              .toList(),
          prefetchHooksCallback: null,
        ),
      );
}

typedef $$StockLocationsTableProcessedTableManager =
    ProcessedTableManager<
      _$AppDatabase,
      $StockLocationsTable,
      StockLocation,
      $$StockLocationsTableFilterComposer,
      $$StockLocationsTableOrderingComposer,
      $$StockLocationsTableAnnotationComposer,
      $$StockLocationsTableCreateCompanionBuilder,
      $$StockLocationsTableUpdateCompanionBuilder,
      (
        StockLocation,
        BaseReferences<_$AppDatabase, $StockLocationsTable, StockLocation>,
      ),
      StockLocation,
      PrefetchHooks Function()
    >;
typedef $$EmployeeLocationPermissionsTableCreateCompanionBuilder =
    EmployeeLocationPermissionsCompanion Function({
      required int personId,
      required int locationId,
      required String module,
      Value<int> rowid,
    });
typedef $$EmployeeLocationPermissionsTableUpdateCompanionBuilder =
    EmployeeLocationPermissionsCompanion Function({
      Value<int> personId,
      Value<int> locationId,
      Value<String> module,
      Value<int> rowid,
    });

class $$EmployeeLocationPermissionsTableFilterComposer
    extends Composer<_$AppDatabase, $EmployeeLocationPermissionsTable> {
  $$EmployeeLocationPermissionsTableFilterComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnFilters<int> get personId => $composableBuilder(
    column: $table.personId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get locationId => $composableBuilder(
    column: $table.locationId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get module => $composableBuilder(
    column: $table.module,
    builder: (column) => ColumnFilters(column),
  );
}

class $$EmployeeLocationPermissionsTableOrderingComposer
    extends Composer<_$AppDatabase, $EmployeeLocationPermissionsTable> {
  $$EmployeeLocationPermissionsTableOrderingComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnOrderings<int> get personId => $composableBuilder(
    column: $table.personId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get locationId => $composableBuilder(
    column: $table.locationId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get module => $composableBuilder(
    column: $table.module,
    builder: (column) => ColumnOrderings(column),
  );
}

class $$EmployeeLocationPermissionsTableAnnotationComposer
    extends Composer<_$AppDatabase, $EmployeeLocationPermissionsTable> {
  $$EmployeeLocationPermissionsTableAnnotationComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  GeneratedColumn<int> get personId =>
      $composableBuilder(column: $table.personId, builder: (column) => column);

  GeneratedColumn<int> get locationId => $composableBuilder(
    column: $table.locationId,
    builder: (column) => column,
  );

  GeneratedColumn<String> get module =>
      $composableBuilder(column: $table.module, builder: (column) => column);
}

class $$EmployeeLocationPermissionsTableTableManager
    extends
        RootTableManager<
          _$AppDatabase,
          $EmployeeLocationPermissionsTable,
          EmployeeLocationPermission,
          $$EmployeeLocationPermissionsTableFilterComposer,
          $$EmployeeLocationPermissionsTableOrderingComposer,
          $$EmployeeLocationPermissionsTableAnnotationComposer,
          $$EmployeeLocationPermissionsTableCreateCompanionBuilder,
          $$EmployeeLocationPermissionsTableUpdateCompanionBuilder,
          (
            EmployeeLocationPermission,
            BaseReferences<
              _$AppDatabase,
              $EmployeeLocationPermissionsTable,
              EmployeeLocationPermission
            >,
          ),
          EmployeeLocationPermission,
          PrefetchHooks Function()
        > {
  $$EmployeeLocationPermissionsTableTableManager(
    _$AppDatabase db,
    $EmployeeLocationPermissionsTable table,
  ) : super(
        TableManagerState(
          db: db,
          table: table,
          createFilteringComposer: () =>
              $$EmployeeLocationPermissionsTableFilterComposer(
                $db: db,
                $table: table,
              ),
          createOrderingComposer: () =>
              $$EmployeeLocationPermissionsTableOrderingComposer(
                $db: db,
                $table: table,
              ),
          createComputedFieldComposer: () =>
              $$EmployeeLocationPermissionsTableAnnotationComposer(
                $db: db,
                $table: table,
              ),
          updateCompanionCallback:
              ({
                Value<int> personId = const Value.absent(),
                Value<int> locationId = const Value.absent(),
                Value<String> module = const Value.absent(),
                Value<int> rowid = const Value.absent(),
              }) => EmployeeLocationPermissionsCompanion(
                personId: personId,
                locationId: locationId,
                module: module,
                rowid: rowid,
              ),
          createCompanionCallback:
              ({
                required int personId,
                required int locationId,
                required String module,
                Value<int> rowid = const Value.absent(),
              }) => EmployeeLocationPermissionsCompanion.insert(
                personId: personId,
                locationId: locationId,
                module: module,
                rowid: rowid,
              ),
          withReferenceMapper: (p0) => p0
              .map((e) => (e.readTable(table), BaseReferences(db, table, e)))
              .toList(),
          prefetchHooksCallback: null,
        ),
      );
}

typedef $$EmployeeLocationPermissionsTableProcessedTableManager =
    ProcessedTableManager<
      _$AppDatabase,
      $EmployeeLocationPermissionsTable,
      EmployeeLocationPermission,
      $$EmployeeLocationPermissionsTableFilterComposer,
      $$EmployeeLocationPermissionsTableOrderingComposer,
      $$EmployeeLocationPermissionsTableAnnotationComposer,
      $$EmployeeLocationPermissionsTableCreateCompanionBuilder,
      $$EmployeeLocationPermissionsTableUpdateCompanionBuilder,
      (
        EmployeeLocationPermission,
        BaseReferences<
          _$AppDatabase,
          $EmployeeLocationPermissionsTable,
          EmployeeLocationPermission
        >,
      ),
      EmployeeLocationPermission,
      PrefetchHooks Function()
    >;
typedef $$SalesTableCreateCompanionBuilder =
    SalesCompanion Function({
      Value<int> saleId,
      required DateTime saleTime,
      Value<int?> customerId,
      required int employeeId,
      Value<String?> comment,
      Value<double> subtotal,
      Value<double> tax,
      Value<double> total,
      Value<int?> invoiceNumber,
      Value<String> saleStatus,
      Value<bool> synced,
      Value<DateTime?> lastSyncedAt,
      Value<int?> remoteSaleId,
    });
typedef $$SalesTableUpdateCompanionBuilder =
    SalesCompanion Function({
      Value<int> saleId,
      Value<DateTime> saleTime,
      Value<int?> customerId,
      Value<int> employeeId,
      Value<String?> comment,
      Value<double> subtotal,
      Value<double> tax,
      Value<double> total,
      Value<int?> invoiceNumber,
      Value<String> saleStatus,
      Value<bool> synced,
      Value<DateTime?> lastSyncedAt,
      Value<int?> remoteSaleId,
    });

class $$SalesTableFilterComposer extends Composer<_$AppDatabase, $SalesTable> {
  $$SalesTableFilterComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnFilters<int> get saleId => $composableBuilder(
    column: $table.saleId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<DateTime> get saleTime => $composableBuilder(
    column: $table.saleTime,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get customerId => $composableBuilder(
    column: $table.customerId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get employeeId => $composableBuilder(
    column: $table.employeeId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get comment => $composableBuilder(
    column: $table.comment,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<double> get subtotal => $composableBuilder(
    column: $table.subtotal,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<double> get tax => $composableBuilder(
    column: $table.tax,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<double> get total => $composableBuilder(
    column: $table.total,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get invoiceNumber => $composableBuilder(
    column: $table.invoiceNumber,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get saleStatus => $composableBuilder(
    column: $table.saleStatus,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<bool> get synced => $composableBuilder(
    column: $table.synced,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<DateTime> get lastSyncedAt => $composableBuilder(
    column: $table.lastSyncedAt,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get remoteSaleId => $composableBuilder(
    column: $table.remoteSaleId,
    builder: (column) => ColumnFilters(column),
  );
}

class $$SalesTableOrderingComposer
    extends Composer<_$AppDatabase, $SalesTable> {
  $$SalesTableOrderingComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnOrderings<int> get saleId => $composableBuilder(
    column: $table.saleId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<DateTime> get saleTime => $composableBuilder(
    column: $table.saleTime,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get customerId => $composableBuilder(
    column: $table.customerId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get employeeId => $composableBuilder(
    column: $table.employeeId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get comment => $composableBuilder(
    column: $table.comment,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<double> get subtotal => $composableBuilder(
    column: $table.subtotal,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<double> get tax => $composableBuilder(
    column: $table.tax,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<double> get total => $composableBuilder(
    column: $table.total,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get invoiceNumber => $composableBuilder(
    column: $table.invoiceNumber,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get saleStatus => $composableBuilder(
    column: $table.saleStatus,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<bool> get synced => $composableBuilder(
    column: $table.synced,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<DateTime> get lastSyncedAt => $composableBuilder(
    column: $table.lastSyncedAt,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get remoteSaleId => $composableBuilder(
    column: $table.remoteSaleId,
    builder: (column) => ColumnOrderings(column),
  );
}

class $$SalesTableAnnotationComposer
    extends Composer<_$AppDatabase, $SalesTable> {
  $$SalesTableAnnotationComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  GeneratedColumn<int> get saleId =>
      $composableBuilder(column: $table.saleId, builder: (column) => column);

  GeneratedColumn<DateTime> get saleTime =>
      $composableBuilder(column: $table.saleTime, builder: (column) => column);

  GeneratedColumn<int> get customerId => $composableBuilder(
    column: $table.customerId,
    builder: (column) => column,
  );

  GeneratedColumn<int> get employeeId => $composableBuilder(
    column: $table.employeeId,
    builder: (column) => column,
  );

  GeneratedColumn<String> get comment =>
      $composableBuilder(column: $table.comment, builder: (column) => column);

  GeneratedColumn<double> get subtotal =>
      $composableBuilder(column: $table.subtotal, builder: (column) => column);

  GeneratedColumn<double> get tax =>
      $composableBuilder(column: $table.tax, builder: (column) => column);

  GeneratedColumn<double> get total =>
      $composableBuilder(column: $table.total, builder: (column) => column);

  GeneratedColumn<int> get invoiceNumber => $composableBuilder(
    column: $table.invoiceNumber,
    builder: (column) => column,
  );

  GeneratedColumn<String> get saleStatus => $composableBuilder(
    column: $table.saleStatus,
    builder: (column) => column,
  );

  GeneratedColumn<bool> get synced =>
      $composableBuilder(column: $table.synced, builder: (column) => column);

  GeneratedColumn<DateTime> get lastSyncedAt => $composableBuilder(
    column: $table.lastSyncedAt,
    builder: (column) => column,
  );

  GeneratedColumn<int> get remoteSaleId => $composableBuilder(
    column: $table.remoteSaleId,
    builder: (column) => column,
  );
}

class $$SalesTableTableManager
    extends
        RootTableManager<
          _$AppDatabase,
          $SalesTable,
          Sale,
          $$SalesTableFilterComposer,
          $$SalesTableOrderingComposer,
          $$SalesTableAnnotationComposer,
          $$SalesTableCreateCompanionBuilder,
          $$SalesTableUpdateCompanionBuilder,
          (Sale, BaseReferences<_$AppDatabase, $SalesTable, Sale>),
          Sale,
          PrefetchHooks Function()
        > {
  $$SalesTableTableManager(_$AppDatabase db, $SalesTable table)
    : super(
        TableManagerState(
          db: db,
          table: table,
          createFilteringComposer: () =>
              $$SalesTableFilterComposer($db: db, $table: table),
          createOrderingComposer: () =>
              $$SalesTableOrderingComposer($db: db, $table: table),
          createComputedFieldComposer: () =>
              $$SalesTableAnnotationComposer($db: db, $table: table),
          updateCompanionCallback:
              ({
                Value<int> saleId = const Value.absent(),
                Value<DateTime> saleTime = const Value.absent(),
                Value<int?> customerId = const Value.absent(),
                Value<int> employeeId = const Value.absent(),
                Value<String?> comment = const Value.absent(),
                Value<double> subtotal = const Value.absent(),
                Value<double> tax = const Value.absent(),
                Value<double> total = const Value.absent(),
                Value<int?> invoiceNumber = const Value.absent(),
                Value<String> saleStatus = const Value.absent(),
                Value<bool> synced = const Value.absent(),
                Value<DateTime?> lastSyncedAt = const Value.absent(),
                Value<int?> remoteSaleId = const Value.absent(),
              }) => SalesCompanion(
                saleId: saleId,
                saleTime: saleTime,
                customerId: customerId,
                employeeId: employeeId,
                comment: comment,
                subtotal: subtotal,
                tax: tax,
                total: total,
                invoiceNumber: invoiceNumber,
                saleStatus: saleStatus,
                synced: synced,
                lastSyncedAt: lastSyncedAt,
                remoteSaleId: remoteSaleId,
              ),
          createCompanionCallback:
              ({
                Value<int> saleId = const Value.absent(),
                required DateTime saleTime,
                Value<int?> customerId = const Value.absent(),
                required int employeeId,
                Value<String?> comment = const Value.absent(),
                Value<double> subtotal = const Value.absent(),
                Value<double> tax = const Value.absent(),
                Value<double> total = const Value.absent(),
                Value<int?> invoiceNumber = const Value.absent(),
                Value<String> saleStatus = const Value.absent(),
                Value<bool> synced = const Value.absent(),
                Value<DateTime?> lastSyncedAt = const Value.absent(),
                Value<int?> remoteSaleId = const Value.absent(),
              }) => SalesCompanion.insert(
                saleId: saleId,
                saleTime: saleTime,
                customerId: customerId,
                employeeId: employeeId,
                comment: comment,
                subtotal: subtotal,
                tax: tax,
                total: total,
                invoiceNumber: invoiceNumber,
                saleStatus: saleStatus,
                synced: synced,
                lastSyncedAt: lastSyncedAt,
                remoteSaleId: remoteSaleId,
              ),
          withReferenceMapper: (p0) => p0
              .map((e) => (e.readTable(table), BaseReferences(db, table, e)))
              .toList(),
          prefetchHooksCallback: null,
        ),
      );
}

typedef $$SalesTableProcessedTableManager =
    ProcessedTableManager<
      _$AppDatabase,
      $SalesTable,
      Sale,
      $$SalesTableFilterComposer,
      $$SalesTableOrderingComposer,
      $$SalesTableAnnotationComposer,
      $$SalesTableCreateCompanionBuilder,
      $$SalesTableUpdateCompanionBuilder,
      (Sale, BaseReferences<_$AppDatabase, $SalesTable, Sale>),
      Sale,
      PrefetchHooks Function()
    >;
typedef $$SaleItemsTableCreateCompanionBuilder =
    SaleItemsCompanion Function({
      Value<int> saleItemId,
      required int saleId,
      required int itemId,
      required String description,
      Value<String?> serialNumber,
      required int lineNumber,
      required double quantityPurchased,
      required double itemCostPrice,
      required double itemUnitPrice,
      Value<double> discountPercent,
      Value<double> itemTax,
      required int itemLocation,
    });
typedef $$SaleItemsTableUpdateCompanionBuilder =
    SaleItemsCompanion Function({
      Value<int> saleItemId,
      Value<int> saleId,
      Value<int> itemId,
      Value<String> description,
      Value<String?> serialNumber,
      Value<int> lineNumber,
      Value<double> quantityPurchased,
      Value<double> itemCostPrice,
      Value<double> itemUnitPrice,
      Value<double> discountPercent,
      Value<double> itemTax,
      Value<int> itemLocation,
    });

class $$SaleItemsTableFilterComposer
    extends Composer<_$AppDatabase, $SaleItemsTable> {
  $$SaleItemsTableFilterComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnFilters<int> get saleItemId => $composableBuilder(
    column: $table.saleItemId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get saleId => $composableBuilder(
    column: $table.saleId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get itemId => $composableBuilder(
    column: $table.itemId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get description => $composableBuilder(
    column: $table.description,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get serialNumber => $composableBuilder(
    column: $table.serialNumber,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get lineNumber => $composableBuilder(
    column: $table.lineNumber,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<double> get quantityPurchased => $composableBuilder(
    column: $table.quantityPurchased,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<double> get itemCostPrice => $composableBuilder(
    column: $table.itemCostPrice,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<double> get itemUnitPrice => $composableBuilder(
    column: $table.itemUnitPrice,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<double> get discountPercent => $composableBuilder(
    column: $table.discountPercent,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<double> get itemTax => $composableBuilder(
    column: $table.itemTax,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get itemLocation => $composableBuilder(
    column: $table.itemLocation,
    builder: (column) => ColumnFilters(column),
  );
}

class $$SaleItemsTableOrderingComposer
    extends Composer<_$AppDatabase, $SaleItemsTable> {
  $$SaleItemsTableOrderingComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnOrderings<int> get saleItemId => $composableBuilder(
    column: $table.saleItemId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get saleId => $composableBuilder(
    column: $table.saleId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get itemId => $composableBuilder(
    column: $table.itemId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get description => $composableBuilder(
    column: $table.description,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get serialNumber => $composableBuilder(
    column: $table.serialNumber,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get lineNumber => $composableBuilder(
    column: $table.lineNumber,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<double> get quantityPurchased => $composableBuilder(
    column: $table.quantityPurchased,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<double> get itemCostPrice => $composableBuilder(
    column: $table.itemCostPrice,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<double> get itemUnitPrice => $composableBuilder(
    column: $table.itemUnitPrice,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<double> get discountPercent => $composableBuilder(
    column: $table.discountPercent,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<double> get itemTax => $composableBuilder(
    column: $table.itemTax,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get itemLocation => $composableBuilder(
    column: $table.itemLocation,
    builder: (column) => ColumnOrderings(column),
  );
}

class $$SaleItemsTableAnnotationComposer
    extends Composer<_$AppDatabase, $SaleItemsTable> {
  $$SaleItemsTableAnnotationComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  GeneratedColumn<int> get saleItemId => $composableBuilder(
    column: $table.saleItemId,
    builder: (column) => column,
  );

  GeneratedColumn<int> get saleId =>
      $composableBuilder(column: $table.saleId, builder: (column) => column);

  GeneratedColumn<int> get itemId =>
      $composableBuilder(column: $table.itemId, builder: (column) => column);

  GeneratedColumn<String> get description => $composableBuilder(
    column: $table.description,
    builder: (column) => column,
  );

  GeneratedColumn<String> get serialNumber => $composableBuilder(
    column: $table.serialNumber,
    builder: (column) => column,
  );

  GeneratedColumn<int> get lineNumber => $composableBuilder(
    column: $table.lineNumber,
    builder: (column) => column,
  );

  GeneratedColumn<double> get quantityPurchased => $composableBuilder(
    column: $table.quantityPurchased,
    builder: (column) => column,
  );

  GeneratedColumn<double> get itemCostPrice => $composableBuilder(
    column: $table.itemCostPrice,
    builder: (column) => column,
  );

  GeneratedColumn<double> get itemUnitPrice => $composableBuilder(
    column: $table.itemUnitPrice,
    builder: (column) => column,
  );

  GeneratedColumn<double> get discountPercent => $composableBuilder(
    column: $table.discountPercent,
    builder: (column) => column,
  );

  GeneratedColumn<double> get itemTax =>
      $composableBuilder(column: $table.itemTax, builder: (column) => column);

  GeneratedColumn<int> get itemLocation => $composableBuilder(
    column: $table.itemLocation,
    builder: (column) => column,
  );
}

class $$SaleItemsTableTableManager
    extends
        RootTableManager<
          _$AppDatabase,
          $SaleItemsTable,
          SaleItem,
          $$SaleItemsTableFilterComposer,
          $$SaleItemsTableOrderingComposer,
          $$SaleItemsTableAnnotationComposer,
          $$SaleItemsTableCreateCompanionBuilder,
          $$SaleItemsTableUpdateCompanionBuilder,
          (SaleItem, BaseReferences<_$AppDatabase, $SaleItemsTable, SaleItem>),
          SaleItem,
          PrefetchHooks Function()
        > {
  $$SaleItemsTableTableManager(_$AppDatabase db, $SaleItemsTable table)
    : super(
        TableManagerState(
          db: db,
          table: table,
          createFilteringComposer: () =>
              $$SaleItemsTableFilterComposer($db: db, $table: table),
          createOrderingComposer: () =>
              $$SaleItemsTableOrderingComposer($db: db, $table: table),
          createComputedFieldComposer: () =>
              $$SaleItemsTableAnnotationComposer($db: db, $table: table),
          updateCompanionCallback:
              ({
                Value<int> saleItemId = const Value.absent(),
                Value<int> saleId = const Value.absent(),
                Value<int> itemId = const Value.absent(),
                Value<String> description = const Value.absent(),
                Value<String?> serialNumber = const Value.absent(),
                Value<int> lineNumber = const Value.absent(),
                Value<double> quantityPurchased = const Value.absent(),
                Value<double> itemCostPrice = const Value.absent(),
                Value<double> itemUnitPrice = const Value.absent(),
                Value<double> discountPercent = const Value.absent(),
                Value<double> itemTax = const Value.absent(),
                Value<int> itemLocation = const Value.absent(),
              }) => SaleItemsCompanion(
                saleItemId: saleItemId,
                saleId: saleId,
                itemId: itemId,
                description: description,
                serialNumber: serialNumber,
                lineNumber: lineNumber,
                quantityPurchased: quantityPurchased,
                itemCostPrice: itemCostPrice,
                itemUnitPrice: itemUnitPrice,
                discountPercent: discountPercent,
                itemTax: itemTax,
                itemLocation: itemLocation,
              ),
          createCompanionCallback:
              ({
                Value<int> saleItemId = const Value.absent(),
                required int saleId,
                required int itemId,
                required String description,
                Value<String?> serialNumber = const Value.absent(),
                required int lineNumber,
                required double quantityPurchased,
                required double itemCostPrice,
                required double itemUnitPrice,
                Value<double> discountPercent = const Value.absent(),
                Value<double> itemTax = const Value.absent(),
                required int itemLocation,
              }) => SaleItemsCompanion.insert(
                saleItemId: saleItemId,
                saleId: saleId,
                itemId: itemId,
                description: description,
                serialNumber: serialNumber,
                lineNumber: lineNumber,
                quantityPurchased: quantityPurchased,
                itemCostPrice: itemCostPrice,
                itemUnitPrice: itemUnitPrice,
                discountPercent: discountPercent,
                itemTax: itemTax,
                itemLocation: itemLocation,
              ),
          withReferenceMapper: (p0) => p0
              .map((e) => (e.readTable(table), BaseReferences(db, table, e)))
              .toList(),
          prefetchHooksCallback: null,
        ),
      );
}

typedef $$SaleItemsTableProcessedTableManager =
    ProcessedTableManager<
      _$AppDatabase,
      $SaleItemsTable,
      SaleItem,
      $$SaleItemsTableFilterComposer,
      $$SaleItemsTableOrderingComposer,
      $$SaleItemsTableAnnotationComposer,
      $$SaleItemsTableCreateCompanionBuilder,
      $$SaleItemsTableUpdateCompanionBuilder,
      (SaleItem, BaseReferences<_$AppDatabase, $SaleItemsTable, SaleItem>),
      SaleItem,
      PrefetchHooks Function()
    >;
typedef $$SalesPaymentsTableCreateCompanionBuilder =
    SalesPaymentsCompanion Function({
      Value<int> paymentId,
      required int saleId,
      required String paymentType,
      required double paymentAmount,
      required DateTime paymentDate,
      Value<String?> employeeName,
      Value<String?> comment,
    });
typedef $$SalesPaymentsTableUpdateCompanionBuilder =
    SalesPaymentsCompanion Function({
      Value<int> paymentId,
      Value<int> saleId,
      Value<String> paymentType,
      Value<double> paymentAmount,
      Value<DateTime> paymentDate,
      Value<String?> employeeName,
      Value<String?> comment,
    });

class $$SalesPaymentsTableFilterComposer
    extends Composer<_$AppDatabase, $SalesPaymentsTable> {
  $$SalesPaymentsTableFilterComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnFilters<int> get paymentId => $composableBuilder(
    column: $table.paymentId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get saleId => $composableBuilder(
    column: $table.saleId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get paymentType => $composableBuilder(
    column: $table.paymentType,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<double> get paymentAmount => $composableBuilder(
    column: $table.paymentAmount,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<DateTime> get paymentDate => $composableBuilder(
    column: $table.paymentDate,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get employeeName => $composableBuilder(
    column: $table.employeeName,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get comment => $composableBuilder(
    column: $table.comment,
    builder: (column) => ColumnFilters(column),
  );
}

class $$SalesPaymentsTableOrderingComposer
    extends Composer<_$AppDatabase, $SalesPaymentsTable> {
  $$SalesPaymentsTableOrderingComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnOrderings<int> get paymentId => $composableBuilder(
    column: $table.paymentId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get saleId => $composableBuilder(
    column: $table.saleId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get paymentType => $composableBuilder(
    column: $table.paymentType,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<double> get paymentAmount => $composableBuilder(
    column: $table.paymentAmount,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<DateTime> get paymentDate => $composableBuilder(
    column: $table.paymentDate,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get employeeName => $composableBuilder(
    column: $table.employeeName,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get comment => $composableBuilder(
    column: $table.comment,
    builder: (column) => ColumnOrderings(column),
  );
}

class $$SalesPaymentsTableAnnotationComposer
    extends Composer<_$AppDatabase, $SalesPaymentsTable> {
  $$SalesPaymentsTableAnnotationComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  GeneratedColumn<int> get paymentId =>
      $composableBuilder(column: $table.paymentId, builder: (column) => column);

  GeneratedColumn<int> get saleId =>
      $composableBuilder(column: $table.saleId, builder: (column) => column);

  GeneratedColumn<String> get paymentType => $composableBuilder(
    column: $table.paymentType,
    builder: (column) => column,
  );

  GeneratedColumn<double> get paymentAmount => $composableBuilder(
    column: $table.paymentAmount,
    builder: (column) => column,
  );

  GeneratedColumn<DateTime> get paymentDate => $composableBuilder(
    column: $table.paymentDate,
    builder: (column) => column,
  );

  GeneratedColumn<String> get employeeName => $composableBuilder(
    column: $table.employeeName,
    builder: (column) => column,
  );

  GeneratedColumn<String> get comment =>
      $composableBuilder(column: $table.comment, builder: (column) => column);
}

class $$SalesPaymentsTableTableManager
    extends
        RootTableManager<
          _$AppDatabase,
          $SalesPaymentsTable,
          SalesPayment,
          $$SalesPaymentsTableFilterComposer,
          $$SalesPaymentsTableOrderingComposer,
          $$SalesPaymentsTableAnnotationComposer,
          $$SalesPaymentsTableCreateCompanionBuilder,
          $$SalesPaymentsTableUpdateCompanionBuilder,
          (
            SalesPayment,
            BaseReferences<_$AppDatabase, $SalesPaymentsTable, SalesPayment>,
          ),
          SalesPayment,
          PrefetchHooks Function()
        > {
  $$SalesPaymentsTableTableManager(_$AppDatabase db, $SalesPaymentsTable table)
    : super(
        TableManagerState(
          db: db,
          table: table,
          createFilteringComposer: () =>
              $$SalesPaymentsTableFilterComposer($db: db, $table: table),
          createOrderingComposer: () =>
              $$SalesPaymentsTableOrderingComposer($db: db, $table: table),
          createComputedFieldComposer: () =>
              $$SalesPaymentsTableAnnotationComposer($db: db, $table: table),
          updateCompanionCallback:
              ({
                Value<int> paymentId = const Value.absent(),
                Value<int> saleId = const Value.absent(),
                Value<String> paymentType = const Value.absent(),
                Value<double> paymentAmount = const Value.absent(),
                Value<DateTime> paymentDate = const Value.absent(),
                Value<String?> employeeName = const Value.absent(),
                Value<String?> comment = const Value.absent(),
              }) => SalesPaymentsCompanion(
                paymentId: paymentId,
                saleId: saleId,
                paymentType: paymentType,
                paymentAmount: paymentAmount,
                paymentDate: paymentDate,
                employeeName: employeeName,
                comment: comment,
              ),
          createCompanionCallback:
              ({
                Value<int> paymentId = const Value.absent(),
                required int saleId,
                required String paymentType,
                required double paymentAmount,
                required DateTime paymentDate,
                Value<String?> employeeName = const Value.absent(),
                Value<String?> comment = const Value.absent(),
              }) => SalesPaymentsCompanion.insert(
                paymentId: paymentId,
                saleId: saleId,
                paymentType: paymentType,
                paymentAmount: paymentAmount,
                paymentDate: paymentDate,
                employeeName: employeeName,
                comment: comment,
              ),
          withReferenceMapper: (p0) => p0
              .map((e) => (e.readTable(table), BaseReferences(db, table, e)))
              .toList(),
          prefetchHooksCallback: null,
        ),
      );
}

typedef $$SalesPaymentsTableProcessedTableManager =
    ProcessedTableManager<
      _$AppDatabase,
      $SalesPaymentsTable,
      SalesPayment,
      $$SalesPaymentsTableFilterComposer,
      $$SalesPaymentsTableOrderingComposer,
      $$SalesPaymentsTableAnnotationComposer,
      $$SalesPaymentsTableCreateCompanionBuilder,
      $$SalesPaymentsTableUpdateCompanionBuilder,
      (
        SalesPayment,
        BaseReferences<_$AppDatabase, $SalesPaymentsTable, SalesPayment>,
      ),
      SalesPayment,
      PrefetchHooks Function()
    >;
typedef $$SyncQueueTableCreateCompanionBuilder =
    SyncQueueCompanion Function({
      Value<int> id,
      required String entityType,
      required int entityId,
      required String operation,
      required String payload,
      required DateTime createdAt,
      Value<int> retryCount,
      Value<String?> lastError,
      Value<bool> synced,
      Value<DateTime?> syncedAt,
    });
typedef $$SyncQueueTableUpdateCompanionBuilder =
    SyncQueueCompanion Function({
      Value<int> id,
      Value<String> entityType,
      Value<int> entityId,
      Value<String> operation,
      Value<String> payload,
      Value<DateTime> createdAt,
      Value<int> retryCount,
      Value<String?> lastError,
      Value<bool> synced,
      Value<DateTime?> syncedAt,
    });

class $$SyncQueueTableFilterComposer
    extends Composer<_$AppDatabase, $SyncQueueTable> {
  $$SyncQueueTableFilterComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnFilters<int> get id => $composableBuilder(
    column: $table.id,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get entityType => $composableBuilder(
    column: $table.entityType,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get entityId => $composableBuilder(
    column: $table.entityId,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get operation => $composableBuilder(
    column: $table.operation,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get payload => $composableBuilder(
    column: $table.payload,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<DateTime> get createdAt => $composableBuilder(
    column: $table.createdAt,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<int> get retryCount => $composableBuilder(
    column: $table.retryCount,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<String> get lastError => $composableBuilder(
    column: $table.lastError,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<bool> get synced => $composableBuilder(
    column: $table.synced,
    builder: (column) => ColumnFilters(column),
  );

  ColumnFilters<DateTime> get syncedAt => $composableBuilder(
    column: $table.syncedAt,
    builder: (column) => ColumnFilters(column),
  );
}

class $$SyncQueueTableOrderingComposer
    extends Composer<_$AppDatabase, $SyncQueueTable> {
  $$SyncQueueTableOrderingComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnOrderings<int> get id => $composableBuilder(
    column: $table.id,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get entityType => $composableBuilder(
    column: $table.entityType,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get entityId => $composableBuilder(
    column: $table.entityId,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get operation => $composableBuilder(
    column: $table.operation,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get payload => $composableBuilder(
    column: $table.payload,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<DateTime> get createdAt => $composableBuilder(
    column: $table.createdAt,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<int> get retryCount => $composableBuilder(
    column: $table.retryCount,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<String> get lastError => $composableBuilder(
    column: $table.lastError,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<bool> get synced => $composableBuilder(
    column: $table.synced,
    builder: (column) => ColumnOrderings(column),
  );

  ColumnOrderings<DateTime> get syncedAt => $composableBuilder(
    column: $table.syncedAt,
    builder: (column) => ColumnOrderings(column),
  );
}

class $$SyncQueueTableAnnotationComposer
    extends Composer<_$AppDatabase, $SyncQueueTable> {
  $$SyncQueueTableAnnotationComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  GeneratedColumn<int> get id =>
      $composableBuilder(column: $table.id, builder: (column) => column);

  GeneratedColumn<String> get entityType => $composableBuilder(
    column: $table.entityType,
    builder: (column) => column,
  );

  GeneratedColumn<int> get entityId =>
      $composableBuilder(column: $table.entityId, builder: (column) => column);

  GeneratedColumn<String> get operation =>
      $composableBuilder(column: $table.operation, builder: (column) => column);

  GeneratedColumn<String> get payload =>
      $composableBuilder(column: $table.payload, builder: (column) => column);

  GeneratedColumn<DateTime> get createdAt =>
      $composableBuilder(column: $table.createdAt, builder: (column) => column);

  GeneratedColumn<int> get retryCount => $composableBuilder(
    column: $table.retryCount,
    builder: (column) => column,
  );

  GeneratedColumn<String> get lastError =>
      $composableBuilder(column: $table.lastError, builder: (column) => column);

  GeneratedColumn<bool> get synced =>
      $composableBuilder(column: $table.synced, builder: (column) => column);

  GeneratedColumn<DateTime> get syncedAt =>
      $composableBuilder(column: $table.syncedAt, builder: (column) => column);
}

class $$SyncQueueTableTableManager
    extends
        RootTableManager<
          _$AppDatabase,
          $SyncQueueTable,
          SyncQueueData,
          $$SyncQueueTableFilterComposer,
          $$SyncQueueTableOrderingComposer,
          $$SyncQueueTableAnnotationComposer,
          $$SyncQueueTableCreateCompanionBuilder,
          $$SyncQueueTableUpdateCompanionBuilder,
          (
            SyncQueueData,
            BaseReferences<_$AppDatabase, $SyncQueueTable, SyncQueueData>,
          ),
          SyncQueueData,
          PrefetchHooks Function()
        > {
  $$SyncQueueTableTableManager(_$AppDatabase db, $SyncQueueTable table)
    : super(
        TableManagerState(
          db: db,
          table: table,
          createFilteringComposer: () =>
              $$SyncQueueTableFilterComposer($db: db, $table: table),
          createOrderingComposer: () =>
              $$SyncQueueTableOrderingComposer($db: db, $table: table),
          createComputedFieldComposer: () =>
              $$SyncQueueTableAnnotationComposer($db: db, $table: table),
          updateCompanionCallback:
              ({
                Value<int> id = const Value.absent(),
                Value<String> entityType = const Value.absent(),
                Value<int> entityId = const Value.absent(),
                Value<String> operation = const Value.absent(),
                Value<String> payload = const Value.absent(),
                Value<DateTime> createdAt = const Value.absent(),
                Value<int> retryCount = const Value.absent(),
                Value<String?> lastError = const Value.absent(),
                Value<bool> synced = const Value.absent(),
                Value<DateTime?> syncedAt = const Value.absent(),
              }) => SyncQueueCompanion(
                id: id,
                entityType: entityType,
                entityId: entityId,
                operation: operation,
                payload: payload,
                createdAt: createdAt,
                retryCount: retryCount,
                lastError: lastError,
                synced: synced,
                syncedAt: syncedAt,
              ),
          createCompanionCallback:
              ({
                Value<int> id = const Value.absent(),
                required String entityType,
                required int entityId,
                required String operation,
                required String payload,
                required DateTime createdAt,
                Value<int> retryCount = const Value.absent(),
                Value<String?> lastError = const Value.absent(),
                Value<bool> synced = const Value.absent(),
                Value<DateTime?> syncedAt = const Value.absent(),
              }) => SyncQueueCompanion.insert(
                id: id,
                entityType: entityType,
                entityId: entityId,
                operation: operation,
                payload: payload,
                createdAt: createdAt,
                retryCount: retryCount,
                lastError: lastError,
                synced: synced,
                syncedAt: syncedAt,
              ),
          withReferenceMapper: (p0) => p0
              .map((e) => (e.readTable(table), BaseReferences(db, table, e)))
              .toList(),
          prefetchHooksCallback: null,
        ),
      );
}

typedef $$SyncQueueTableProcessedTableManager =
    ProcessedTableManager<
      _$AppDatabase,
      $SyncQueueTable,
      SyncQueueData,
      $$SyncQueueTableFilterComposer,
      $$SyncQueueTableOrderingComposer,
      $$SyncQueueTableAnnotationComposer,
      $$SyncQueueTableCreateCompanionBuilder,
      $$SyncQueueTableUpdateCompanionBuilder,
      (
        SyncQueueData,
        BaseReferences<_$AppDatabase, $SyncQueueTable, SyncQueueData>,
      ),
      SyncQueueData,
      PrefetchHooks Function()
    >;

class $AppDatabaseManager {
  final _$AppDatabase _db;
  $AppDatabaseManager(this._db);
  $$PeopleTableTableManager get people =>
      $$PeopleTableTableManager(_db, _db.people);
  $$EmployeesTableTableManager get employees =>
      $$EmployeesTableTableManager(_db, _db.employees);
  $$AppConfigTableTableManager get appConfig =>
      $$AppConfigTableTableManager(_db, _db.appConfig);
  $$ItemsTableTableManager get items =>
      $$ItemsTableTableManager(_db, _db.items);
  $$ItemQuantitiesTableTableManager get itemQuantities =>
      $$ItemQuantitiesTableTableManager(_db, _db.itemQuantities);
  $$StockLocationsTableTableManager get stockLocations =>
      $$StockLocationsTableTableManager(_db, _db.stockLocations);
  $$EmployeeLocationPermissionsTableTableManager
  get employeeLocationPermissions =>
      $$EmployeeLocationPermissionsTableTableManager(
        _db,
        _db.employeeLocationPermissions,
      );
  $$SalesTableTableManager get sales =>
      $$SalesTableTableManager(_db, _db.sales);
  $$SaleItemsTableTableManager get saleItems =>
      $$SaleItemsTableTableManager(_db, _db.saleItems);
  $$SalesPaymentsTableTableManager get salesPayments =>
      $$SalesPaymentsTableTableManager(_db, _db.salesPayments);
  $$SyncQueueTableTableManager get syncQueue =>
      $$SyncQueueTableTableManager(_db, _db.syncQueue);
}
