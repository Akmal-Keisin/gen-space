## provinces
| Column Name | Data Type                | Attributes                      | Comment |
| ----------- | ------------------------ | ------------------------------- | ------- |
| id          | big serial               | PRIMARY KEY                     |         |
| name        | varchar(255)             | NOT NULL REFERENCES visits (id) |         |
| created_at  | timestamp with time zone | NOT NULL                        |         |
| updated_at  | timestamp with time zone |                                 |         |
| deleted_at  | timestamp with time zone |                                 |         |

## cities
| Column Name | Data Type                | Attributes                         | Comment |
| ----------- | ------------------------ | ---------------------------------- | ------- |
| id          | big serial               | PRIMARY KEY                        |         |
| province_id | bigint                   | NOT NULL REFERENCES provinces (id) |         |
| name        | varchar(255)             | NOT NULL                           |         |
| created_at  | timestamp with time zone | NOT NULL                           |         |
| updated_at  | timestamp with time zone |                                    |         |
| deleted_at  | timestamp with time zone |                                    |         |

## regions

| Column Name | Data Type                | Attributes                      | Comment |
| ----------- | ------------------------ | ------------------------------- | ------- |
| id          | big serial               | PRIMARY KEY                     |         |
| city_id     | bigint                   | NOT NULL REFERENCES cities (id) |         |
| name        | varchar(255)             | NOT NULL                        |         |
| created_at  | timestamp with time zone | NOT NULL                        |         |
| updated_at  | timestamp with time zone |                                 |         |
| deleted_at  | timestamp with time zone |                                 |         |

## villages
| Column Name | Data Type                | Attributes                       | Comment |
| ----------- | ------------------------ | -------------------------------- | ------- |
| id          | big serial               | PRIMARY KEY                      |         |
| region_id   | bigint                   | NOT NULL REFERENCES regions (id) |         |
| name        | varchar(255)             | NOT NULL                         |         |
| created_at  | timestamp with time zone | NOT NULL                         |         |
| updated_at  | timestamp with time zone |                                  |         |
| deleted_at  | timestamp with time zone |                                  |         |

## groups
| Column Name | Data Type                | Attributes                        | Comment |
| ----------- | ------------------------ | --------------------------------- | ------- |
| id          | big serial               | PRIMARY KEY                       |         |
| village_id  | bigint                   | NOT NULL REFERENCES villages (id) |         |
| name        | varchar(255)             | NOT NULL                          |         |
| created_at  | timestamp with time zone | NOT NULL                          |         |
| updated_at  | timestamp with time zone |                                   |         |
| deleted_at  | timestamp with time zone |                                   |         |

## permissions
| Column Name | Data Type                | Attributes      | Comment |
| ----------- | ------------------------ | --------------- | ------- |
| id          | big serial               | PRIMARY KEY     |         |
| name        | varchar(255)             | NOT NULL UNIQUE |         |
| created_at  | timestamp with time zone | NOT NULL        |         |
| updated_at  | timestamp with time zone |                 |         |
| deleted_at  | timestamp with time zone |                 |         |

## roles
| Column Name | Data Type                | Attributes  | Comment |
| ----------- | ------------------------ | ----------- | ------- |
| id          | big serial               | PRIMARY KEY |         |
| name        | varchar(255)             | NOT NULL    |         |
| created_at  | timestamp with time zone | NOT NULL    |         |
| updated_at  | timestamp with time zone |             |         |
| deleted_at  | timestamp with time zone |             |         |

## role_permission
| Column Name   | Data Type                | Attributes                           | Comment |
| ------------- | ------------------------ | ------------------------------------ | ------- |
| id            | big serial               | PRIMARY KEY                          |         |
| role_id       | bigint                   | NOT NULL REFERENCES roles (id)       |         |
| permission_id | bigint                   | NOT NULL REFERENCES permissions (id) |         |
| created_at    | timestamp with time zone | NOT NULL                             |         |
| updated_at    | timestamp with time zone |                                      |         |

## users
| Column Name | Data Type                | Attributes                      | Comment |
| ----------- | ------------------------ | ------------------------------- | ------- |
| id          | big serial               | PRIMARY KEY                     |         |
| group_id    | bigint                   | NOT NULL REFERENCES groups (id) |         |
| name        | varchar(255)             | NOT NULL                        |         |
| email       | varchar(255)             | NOT NULL UNIQUE                 |         |
| created_at  | timestamp with time zone | NOT NULL                        |         |
| updated_at  | timestamp with time zone |                                 |         |
| deleted_at  | timestamp with time zone |                                 |         |

## user_role
| Column Name | Data Type                | Attributes                     | Comment |
| ----------- | ------------------------ | ------------------------------ | ------- |
| id          | big serial               | PRIMARY KEY                    |         |
| role_id     | bigint                   | NOT NULL REFERENCES roles (id) |         |
| user_id     | bigint                   | NOT NULL REFERENCES users (id) |         |
| created_at  | timestamp with time zone | NOT NULL                       |         |
| updated_at  | timestamp with time zone |                                |         |
