- [users](#users)
- [admins](#admins)
- [password\_reset\_tokens](#password_reset_tokens)
- [sessions](#sessions)
- [cache](#cache)
- [cache\_locks](#cache_locks)
- [jobs](#jobs)
- [job\_batches](#job_batches)
- [failed\_jobs](#failed_jobs)
- [provinces](#provinces)
- [regencies](#regencies)
- [regions](#regions)
- [villages](#villages)
- [groups](#groups)
- [user\_bio\_data](#user_bio_data)
- [user\_foreigner\_data](#user_foreigner_data)
- [user\_education\_elementary](#user_education_elementary)
- [user\_education\_junior\_high](#user_education_junior_high)
- [user\_education\_senior\_high](#user_education_senior_high)
- [user\_education\_college](#user_education_college)
- [user\_job\_data](#user_job_data)
- [user\_marriage\_data](#user_marriage_data)


## users
| Column Name    | Data Type                | Attributes                                          | Comment              |
| -------------- | ------------------------ | --------------------------------------------------- | -------------------- |
| id             | big serial               | PRIMARY KEY                                         |                      |
| name           | varchar(255)             | NOT NULL                                            |                      |
| phone_number   | varchar(255)             | NOT NULL, UNIQUE                                    |                      |
| password       | varchar(255)             | NOT NULL                                            |                      |
| remember_token | varchar(100)             | NULLABLE                                            |                      |
| group_id       | bigint                   | NULLABLE, INDEX, FK -> groups(id) ON DELETE CASCADE | User's current group |
| created_at     | timestamp with time zone | NULLABLE                                            |                      |
| updated_at     | timestamp with time zone | NULLABLE                                            |                      |

## admins
Note: Planned table (not yet present in migrations); mirrors `users` but uses phone number as the primary identifier instead of email.

| Column Name       | Data Type                | Attributes       | Comment                     |
| ----------------- | ------------------------ | ---------------- | --------------------------- |
| id                | big serial               | PRIMARY KEY      |                             |
| name              | varchar(255)             | NOT NULL         |                             |
| phone_number      | varchar(255)             | NOT NULL, UNIQUE | Primary login identifier    |
| phone_verified_at | timestamp with time zone | NULLABLE         | Mirror of email_verified_at |
| password          | varchar(255)             | NOT NULL         |                             |
| remember_token    | varchar(100)             | NULLABLE         |                             |
| created_at        | timestamp with time zone | NULLABLE         |                             |
| updated_at        | timestamp with time zone | NULLABLE         |                             |

## password_reset_tokens
| Column Name | Data Type                | Attributes  | Comment |
| ----------- | ------------------------ | ----------- | ------- |
| email       | varchar(255)             | PRIMARY KEY |         |
| token       | varchar(255)             | NOT NULL    |         |
| created_at  | timestamp with time zone | NULLABLE    |         |

## sessions
| Column Name   | Data Type    | Attributes      | Comment |
| ------------- | ------------ | --------------- | ------- |
| id            | varchar(255) | PRIMARY KEY     |         |
| user_id       | bigint       | NULLABLE, INDEX |         |
| ip_address    | varchar(45)  | NULLABLE        |         |
| user_agent    | text         | NULLABLE        |         |
| payload       | longtext     | NOT NULL        |         |
| last_activity | integer      | NOT NULL, INDEX |         |

## cache
| Column Name | Data Type    | Attributes  | Comment |
| ----------- | ------------ | ----------- | ------- |
| key         | varchar(255) | PRIMARY KEY |         |
| value       | mediumtext   | NOT NULL    |         |
| expiration  | integer      | NOT NULL    |         |

## cache_locks
| Column Name | Data Type    | Attributes  | Comment |
| ----------- | ------------ | ----------- | ------- |
| key         | varchar(255) | PRIMARY KEY |         |
| owner       | varchar(255) | NOT NULL    |         |
| expiration  | integer      | NOT NULL    |         |

## jobs
| Column Name  | Data Type    | Attributes                                   | Comment |
| ------------ | ------------ | -------------------------------------------- | ------- |
| id           | big serial   | PRIMARY KEY                                  |         |
| group_id     | bigint       | NULLABLE, FK -> groups(id) ON DELETE CASCADE |         |
| queue        | varchar(255) | NOT NULL, INDEX                              |         |
| payload      | longtext     | NOT NULL                                     |         |
| attempts     | tinyint      | UNSIGNED, NOT NULL                           |         |
| reserved_at  | integer      | UNSIGNED, NULLABLE                           |         |
| available_at | integer      | UNSIGNED, NOT NULL                           |         |
| created_at   | integer      | UNSIGNED, NOT NULL                           |         |

## job_batches
| Column Name    | Data Type    | Attributes  | Comment |
| -------------- | ------------ | ----------- | ------- |
| id             | varchar(255) | PRIMARY KEY |         |
| name           | varchar(255) | NOT NULL    |         |
| total_jobs     | integer      | NOT NULL    |         |
| pending_jobs   | integer      | NOT NULL    |         |
| failed_jobs    | integer      | NOT NULL    |         |
| failed_job_ids | longtext     | NOT NULL    |         |
| options        | mediumtext   | NULLABLE    |         |
| cancelled_at   | integer      | NULLABLE    |         |
| created_at     | integer      | NOT NULL    |         |
| finished_at    | integer      | NULLABLE    |         |

## failed_jobs
| Column Name | Data Type    | Attributes                | Comment |
| ----------- | ------------ | ------------------------- | ------- |
| id          | big serial   | PRIMARY KEY               |         |
| uuid        | varchar(255) | NOT NULL, UNIQUE          |         |
| connection  | text         | NOT NULL                  |         |
| queue       | text         | NOT NULL                  |         |
| payload     | longtext     | NOT NULL                  |         |
| exception   | longtext     | NOT NULL                  |         |
| failed_at   | timestamp    | DEFAULT CURRENT_TIMESTAMP |         |

## provinces
| Column Name | Data Type                | Attributes  | Comment |
| ----------- | ------------------------ | ----------- | ------- |
| id          | big serial               | PRIMARY KEY |         |
| province    | varchar(255)             | NOT NULL    |         |
| created_at  | timestamp with time zone | NULLABLE    |         |
| updated_at  | timestamp with time zone | NULLABLE    |         |
| deleted_at  | timestamp with time zone | NULLABLE    |         |

## regencies
| Column Name | Data Type                | Attributes                                      | Comment |
| ----------- | ------------------------ | ----------------------------------------------- | ------- |
| id          | big serial               | PRIMARY KEY                                     |         |
| province_id | bigint                   | NOT NULL, FK -> provinces(id) ON DELETE CASCADE |         |
| regency     | varchar(255)             | NOT NULL                                        |         |
| type        | enum('Kota','Kabupaten') | NOT NULL                                        |         |
| created_at  | timestamp with time zone | NULLABLE                                        |         |
| updated_at  | timestamp with time zone | NULLABLE                                        |         |
| deleted_at  | timestamp with time zone | NULLABLE                                        |         |

## regions
| Column Name | Data Type                | Attributes                                      | Comment |
| ----------- | ------------------------ | ----------------------------------------------- | ------- |
| id          | big serial               | PRIMARY KEY                                     |         |
| regency_id  | bigint                   | NOT NULL, FK -> regencies(id) ON DELETE CASCADE |         |
| name        | varchar(255)             | NOT NULL                                        |         |
| created_at  | timestamp with time zone | NULLABLE                                        |         |
| updated_at  | timestamp with time zone | NULLABLE                                        |         |
| deleted_at  | timestamp with time zone | NULLABLE                                        |         |

## villages
| Column Name | Data Type                | Attributes                                    | Comment |
| ----------- | ------------------------ | --------------------------------------------- | ------- |
| id          | big serial               | PRIMARY KEY                                   |         |
| region_id   | bigint                   | NOT NULL, FK -> regions(id) ON DELETE CASCADE |         |
| name        | varchar(255)             | NOT NULL                                      |         |
| created_at  | timestamp with time zone | NULLABLE                                      |         |
| updated_at  | timestamp with time zone | NULLABLE                                      |         |
| deleted_at  | timestamp with time zone | NULLABLE                                      |         |

## groups
| Column Name | Data Type                | Attributes                                     | Comment |
| ----------- | ------------------------ | ---------------------------------------------- | ------- |
| id          | big serial               | PRIMARY KEY                                    |         |
| village_id  | bigint                   | NOT NULL, FK -> villages(id) ON DELETE CASCADE |         |
| name        | varchar(255)             | NOT NULL                                       |         |
| created_at  | timestamp with time zone | NULLABLE                                       |         |
| updated_at  | timestamp with time zone | NULLABLE                                       |         |
| deleted_at  | timestamp with time zone | NULLABLE                                       |         |

## user_bio_data
| Column Name        | Data Type                | Attributes                                          | Comment                        |
| ------------------ | ------------------------ | --------------------------------------------------- | ------------------------------ |
| id                 | big serial               | PRIMARY KEY                                         |                                |
| user_id            | bigint                   | NOT NULL, UNIQUE, FK -> users(id) ON DELETE CASCADE | One-to-one with users          |
| profile_photo_path | varchar(2048)            | NULLABLE                                            | Stored path                    |
| full_name          | varchar(255)             | NULLABLE                                            | Synced with users.name         |
| phone_number       | varchar(255)             | NULLABLE                                            | Synced with users.phone_number |
| nickname           | varchar(255)             | NULLABLE                                            |                                |
| birth_city         | varchar(255)             | NULLABLE                                            |                                |
| date_of_birth      | date                     | NULLABLE                                            |                                |
| gender             | enum('male','female')    | NULLABLE                                            |                                |
| talent             | text                     | NULLABLE                                            |                                |
| interests          | text                     | NULLABLE                                            |                                |
| father_name        | varchar(255)             | NULLABLE                                            |                                |
| father_phone       | varchar(255)             | NULLABLE                                            |                                |
| mother_name        | varchar(255)             | NULLABLE                                            |                                |
| mother_phone       | varchar(255)             | NULLABLE                                            |                                |
| created_at         | timestamp with time zone | NULLABLE                                            |                                |
| updated_at         | timestamp with time zone | NULLABLE                                            |                                |

## user_foreigner_data
| Column Name | Data Type                | Attributes                                          | Comment |
| ----------- | ------------------------ | --------------------------------------------------- | ------- |
| id          | big serial               | PRIMARY KEY                                         |         |
| user_id     | bigint                   | NOT NULL, UNIQUE, FK -> users(id) ON DELETE CASCADE |         |
| province_id | bigint                   | NULLABLE, FK -> provinces(id) ON DELETE SET NULL    | Origin  |
| regency_id  | bigint                   | NULLABLE, FK -> regencies(id) ON DELETE SET NULL    | Origin  |
| region_id   | bigint                   | NULLABLE, FK -> regions(id) ON DELETE SET NULL      | Origin  |
| village_id  | bigint                   | NULLABLE, FK -> villages(id) ON DELETE SET NULL     | Origin  |
| group_id    | bigint                   | NULLABLE, FK -> groups(id) ON DELETE SET NULL       | Origin  |
| created_at  | timestamp with time zone | NULLABLE                                            |         |
| updated_at  | timestamp with time zone | NULLABLE                                            |         |

## user_education_elementary
| Column Name  | Data Type                | Attributes                                          | Comment |
| ------------ | ------------------------ | --------------------------------------------------- | ------- |
| id           | big serial               | PRIMARY KEY                                         |         |
| user_id      | bigint                   | NOT NULL, UNIQUE, FK -> users(id) ON DELETE CASCADE |         |
| name         | varchar(255)             | NULLABLE                                            |         |
| address      | varchar(255)             | NULLABLE                                            |         |
| year_entered | smallint                 | UNSIGNED, NULLABLE                                  |         |
| created_at   | timestamp with time zone | NULLABLE                                            |         |
| updated_at   | timestamp with time zone | NULLABLE                                            |         |

## user_education_junior_high
| Column Name  | Data Type                | Attributes                                          | Comment |
| ------------ | ------------------------ | --------------------------------------------------- | ------- |
| id           | big serial               | PRIMARY KEY                                         |         |
| user_id      | bigint                   | NOT NULL, UNIQUE, FK -> users(id) ON DELETE CASCADE |         |
| name         | varchar(255)             | NULLABLE                                            |         |
| address      | varchar(255)             | NULLABLE                                            |         |
| year_entered | smallint                 | UNSIGNED, NULLABLE                                  |         |
| created_at   | timestamp with time zone | NULLABLE                                            |         |
| updated_at   | timestamp with time zone | NULLABLE                                            |         |

## user_education_senior_high
| Column Name  | Data Type                              | Attributes                                          | Comment                            |
| ------------ | -------------------------------------- | --------------------------------------------------- | ---------------------------------- |
| id           | big serial                             | PRIMARY KEY                                         |                                    |
| user_id      | bigint                                 | NOT NULL, UNIQUE, FK -> users(id) ON DELETE CASCADE |                                    |
| name         | varchar(255)                           | NULLABLE                                            |                                    |
| address      | varchar(255)                           | NULLABLE                                            |                                    |
| is_smk       | boolean                                | NULLABLE                                            | Vocational school indicator        |
| smk_major    | varchar(255)                           | NULLABLE                                            | Required if is_smk = true (by app) |
| year_entered | smallint                               | UNSIGNED, NULLABLE                                  |                                    |
| status       | enum('enrolled','graduated','dropped') | NULLABLE                                            |                                    |
| created_at   | timestamp with time zone               | NULLABLE                                            |                                    |
| updated_at   | timestamp with time zone               | NULLABLE                                            |                                    |

## user_education_college
| Column Name   | Data Type                                      | Attributes                                          | Comment |
| ------------- | ---------------------------------------------- | --------------------------------------------------- | ------- |
| id            | big serial                                     | PRIMARY KEY                                         |         |
| user_id       | bigint                                         | NOT NULL, UNIQUE, FK -> users(id) ON DELETE CASCADE |         |
| name          | varchar(255)                                   | NULLABLE                                            |         |
| faculty       | varchar(255)                                   | NULLABLE                                            |         |
| study_program | varchar(255)                                   | NULLABLE                                            |         |
| year_entered  | smallint                                       | UNSIGNED, NULLABLE                                  |         |
| semester      | tinyint                                        | UNSIGNED, NULLABLE                                  |         |
| status        | enum('enrolled','leave','graduated','dropped') | NULLABLE                                            |         |
| created_at    | timestamp with time zone                       | NULLABLE                                            |         |
| updated_at    | timestamp with time zone                       | NULLABLE                                            |         |

## user_job_data
| Column Name       | Data Type                                                                     | Attributes                                          | Comment |
| ----------------- | ----------------------------------------------------------------------------- | --------------------------------------------------- | ------- |
| id                | big serial                                                                    | PRIMARY KEY                                         |         |
| user_id           | bigint                                                                        | NOT NULL, UNIQUE, FK -> users(id) ON DELETE CASCADE |         |
| employment_status | enum('working','open_to_work','not_working')                                  | NULLABLE                                            |         |
| employment_type   | enum('full_time','freelance','part_time','contract','volunteer','internship') | NULLABLE                                            |         |
| job_title         | varchar(255)                                                                  | NULLABLE                                            |         |
| address           | varchar(255)                                                                  | NULLABLE                                            |         |
| created_at        | timestamp with time zone                                                      | NULLABLE                                            |         |
| updated_at        | timestamp with time zone                                                      | NULLABLE                                            |         |

## user_marriage_data
| Column Name         | Data Type                                             | Attributes                                          | Comment |
| ------------------- | ----------------------------------------------------- | --------------------------------------------------- | ------- |
| id                  | big serial                                            | PRIMARY KEY                                         |         |
| user_id             | bigint                                                | NOT NULL, UNIQUE, FK -> users(id) ON DELETE CASCADE |         |
| status              | enum('ready_to_marry','not_ready','open_to_guidance') | NULLABLE                                            |         |
| candidate_criteria  | text                                                  | NULLABLE                                            |         |
| target_marriage_age | tinyint                                               | UNSIGNED, NULLABLE                                  |         |
| created_at          | timestamp with time zone                              | NULLABLE                                            |         |
| updated_at          | timestamp with time zone                              | NULLABLE                                            |         |
