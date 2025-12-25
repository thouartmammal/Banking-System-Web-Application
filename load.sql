LOAD DATA LOCAL INFILE '/home/hle12/account_type.csv'
INTO TABLE Account_Type
FIELDS TERMINATED BY ','
IGNORE 1 ROWS
(Account_Type, Interest_Rate, Account_Interest_Change_Frequency);

LOAD DATA LOCAL INFILE '/home/hle12/branch.csv'
INTO TABLE Branch
FIELDS TERMINATED BY ','
IGNORE 1 ROWS
(Branch_ID, Branch_Name, Street, City, State, Phone_Number);

LOAD DATA LOCAL INFILE '/home/hle12/customer.csv'
INTO TABLE Customer
FIELDS TERMINATED BY ','
IGNORE 1 ROWS
(Customer_ID, Customer_Type, First_Name, Last_Name, Street, City, State, Nationality, Phone_Number, Email, Date_of_Birth, Username, Password);

LOAD DATA LOCAL INFILE '/home/hle12/employee_type.csv'
INTO TABLE Employee_Type
FIELDS TERMINATED BY ','
IGNORE 1 ROWS
(Employee_Type, Access_Level);

LOAD DATA LOCAL INFILE '/home/hle12/employee_role.csv'
INTO TABLE Employee_Role
FIELDS TERMINATED BY ','
LINES TERMINATED BY '\r\n'
IGNORE 1 ROWS
(Employee_Role, Employee_Type);

LOAD DATA LOCAL INFILE '/home/hle12/employee.csv'
INTO TABLE Employee
FIELDS TERMINATED BY ','
IGNORE 1 ROWS
(Employee_ID, Branch_ID, Last_Name, First_Name, Employee_Role, Status, Username, Password);

LOAD DATA LOCAL INFILE '/home/hle12/account.csv'
INTO TABLE Account
FIELDS TERMINATED BY ','
IGNORE 1 ROWS
(Account_Number, Customer_ID, Account_Type, Last_Interest_Applied, Account_Balance, Date_Opened, Date_Closed, Account_Status);

LOAD DATA LOCAL INFILE '/home/hle12/transaction.csv'
INTO TABLE Bank_Transaction
FIELDS TERMINATED BY ','
IGNORE 1 ROWS
(Transaction_ID, Account_Number, Employee_ID, Transaction_Type, Amount, Transaction_Date);

LOAD DATA LOCAL INFILE '/home/hle12/loan_type.csv'
INTO TABLE Loan_Type
FIELDS TERMINATED BY ','
IGNORE 1 ROWS
(Loan_Type, Interest_Rate, Loan_Term);

LOAD DATA LOCAL INFILE '/home/hle12/loan.csv'
INTO TABLE Loan
FIELDS TERMINATED BY ','
IGNORE 1 ROWS
(Loan_ID, Customer_ID, Branch_ID, Loan_Type, Principal_Amount, Start_Date, End_Date, Status, Approved_By, Current_Balance, Password);

LOAD DATA LOCAL INFILE '/home/hle12/loan_transaction.csv'
INTO TABLE Loan_Transaction
FIELDS TERMINATED BY ','
IGNORE 1 ROWS
(Loan_Transaction_ID, Loan_ID, Employee_ID, Transaction_Date, Amount, Transaction_Type, Notes);
