
# Enum course_level {
#   debutant
#   intermediaire
#   avance
# }

# Enum course_language {
#   fr
#   en
#   ar
# }

# Enum course_status {
#   draft
#   published
# }

# Enum user_role{
#   admin
#   apprenant
# }

# Table categories {
#   id int [pk, increment]
#   name varchar(50) [not null, unique]
#   description text [null]
#   created_at date [default: `CURRENT_DATE`]
# }

# Table courses {
#   id int [pk, increment]
#   category_id int [not null]
#   title varchar(50) [not null]
#   description text [null]
#   trainer varchar(50) [not null]
#   level course_level [not null]
#   language course_language [not null, default: 'fr']
#   duration_hours int [not null, check: `duration_hours > 0`]
#   price decimal(8,2) [not null, default: 0, check: `price >= 0`]
#   rating decimal(2,1) [null, check: `rating <= 5 AND rating >= 0`]
#   enrollments int [not null, default: 0, check: `enrollments >= 0`]
#   status course_status [not null, default: 'draft']
#   published_at date [null]
# }

# Table users {
#   id int [pk, increment]
#   name varchar(50) [not null]
#   email varchar(255) [not null, unique]
#   password varchar(255) [not null]
#   role user_role [not null , default: 'apprenant']
#   created_at datetime [default: `CURRENT_TIMESTAMP` , not null]

# }

# Table lessons {
#   id int [pk, increment]
#   course_id int [not null]
#   title varchar(50) [not null]
#   position int [not null, check: `position > 0` ]
#   duration_minutes int [not null, check: `duration_minutes > 0`]
# }

# Table enrollments{
#   id int [pk, increment]
#   user_id int [not null]
#   course_id int [not null]
#   enrolled_at date [default: `CURRENT_DATE`, not null]
#   progress int [not null, default: 0, check: `progress >= 0 AND progress <= 100`]
# }


# Ref: enrollments.user_id > users.id [delete: cascade, update: cascade]
# Ref: enrollments.course_id > courses.id [delete: restrict, update: cascade]

# Ref: lessons.course_id > courses.id [delete: cascade, update: cascade]
# Ref: courses.category_id > categories.id [delete: restrict, update: cascade]