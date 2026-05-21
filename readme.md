# Mini MVC PHP Native - Notes Lanjutan

## Tujuan

Project ini dibuat untuk recall ulang fondasi PHP native:

- Pretty URL
- Routing manual
- Controller
- Model
- View
- Partial PHP
- AJAX jQuery
- Layout reusable
- Helper `base_url()`

---

## Struktur Folder Ideal

```txt
minimvc/
│
├── index.php
├── .htaccess
│
├── app/
│   ├── config/
│   │   └── database.php
│   ├── controllers/
│   │   └── UserController.php
│   ├── models/
│   │   └── UserModel.php
│   └── helpers/
│       └── url_helper.php
│
├── views/
│   ├── layouts/
│   │   ├── header.php
│   │   ├── sidebar.php
│   │   ├── topbar.php
│   │   └── footer.php
│   │
│   └── user/
│       ├── index.php
│       ├── form.php
│       └── table.php
│
└── public/
    └── assets/
        ├── css/
        ├── js/
        ├── img/
        └── plugins/


