# User Story

If user can not find the vendor in catalogue they can request directly by Hit a Button Request on front page
It will be multistep form :

1. User will be asked for the personal info in Indonesian language (Nama , Jabatan , Area , No Telepon , Email)
2. User should choose the category in the dropdown (searchable based on category data by category type id vendor)
3. User should enter the project information (Nama Project,Detail Scope Pekerjaan,Lokasi Pekerjaan,tipe request (Sourcing Supplier/Penawaran Harga),estimasi budget project,apakah ada kompetitor lain selain ISS)
4. Based on Budget project , system will inform :
   4.1 < 110 million IDR can be 1 quotation , and ask user if they have reference vendor ? if yes user should inform name vendor , pic name , phone and email if not continue to 5
   4.2 > 110 million and < 500 million should be 2 Quotation and continue to 5
5. Ask coverage area of the project on Meter square
6. Ask if it high risk of work give Multiple selection (Bekerja di Ketinggian,Confined Space,Hot Work, Other (user harus menulis secara spesifik))
7. Ask if need special license to carried the work , if yes , user should input the detail
8. Ask if have specific timeframe to finish the work , user should input the detail
9. reference of picture or video if available (optional)
10. Button finish will save the request with created Request No and status New and email the request to Buyer/Specialist based on Buyer specialist table
11. Buyer/Specialist should give the solution of the request trough admin panel (record solution name,attachment,completion date) and it email to user/requestor
