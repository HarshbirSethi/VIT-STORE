VIT STORE – SETUP NOTES
-----------------------

1. Database
-----------
- Import the provided SQL / DB_Schema.txt into phpMyAdmin.
- Make sure the database name is: vit_store

2. Create an admin user (manual step)
-------------------------------------
By default, users who register from the website are created as "customer".
To log in to the ADMIN section you must change one user to role = 'admin'.

Do this in phpMyAdmin:

    USE vit_store;
    UPDATE users
    SET role = 'admin'
    WHERE email = 'your_email@example.com';

- Replace your_email@example.com with the email you used to register.
- After this you can open: http://localhost/VIT_STORE/admin/dashboard.php

3. Product images
-----------------
The sample products use image files stored in:
    /assets/images/

If images are not showing, update the product records in phpMyAdmin so the
"image" column matches the actual file names.

Example SQL:

    USE vit_store;
    UPDATE products
    SET image = 'book1.jpeg'
    WHERE name = 'Algorithms Unlocked';

    UPDATE products
    SET image = 'book2.jpeg'
    WHERE name = 'Web Development Handbook';

    UPDATE products
    SET image = 'charger.jpeg'
    WHERE name = 'USB-C Charger 65W';

Make sure these files exist in: /assets/images/