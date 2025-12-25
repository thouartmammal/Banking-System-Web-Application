DROP TABLE IF EXISTS Loan_Transaction;
DROP TABLE IF EXISTS Loan;
DROP TABLE IF EXISTS Loan_Type;
DROP TABLE IF EXISTS Bank_Transaction;
DROP TABLE IF EXISTS Account;
DROP TABLE IF EXISTS Account_Type;
DROP TABLE IF EXISTS Employee;
DROP TABLE IF EXISTS Employee_Role;
DROP TABLE IF EXISTS Employee_Type;
DROP TABLE IF EXISTS Branch;
DROP TABLE IF EXISTS Customer;

CREATE TABLE Employee_Type (
    Employee_Type VARCHAR(20) PRIMARY KEY,
    Access_Level VARCHAR(20) NOT NULL
);

CREATE TABLE Employee_Role (
    Employee_Role VARCHAR(50) PRIMARY KEY,
    Employee_Type VARCHAR(20) NOT NULL,
    FOREIGN KEY (Employee_Type) REFERENCES Employee_Type(Employee_Type)
);

CREATE TABLE Branch (
    Branch_ID INT AUTO_INCREMENT PRIMARY KEY,
    Branch_Name VARCHAR(100),
    Street VARCHAR(100),
    City VARCHAR(50),
    State VARCHAR(50),
    Phone_Number VARCHAR(20)
);

CREATE TABLE Customer (
    Customer_ID INT AUTO_INCREMENT PRIMARY KEY,
    Customer_Type VARCHAR(50),
    First_Name VARCHAR(50),
    Last_Name VARCHAR(50),
    Street VARCHAR(100),
    City VARCHAR(50),
    State VARCHAR(50),
    Nationality VARCHAR(50),
    Phone_Number VARCHAR(20),
    Email VARCHAR(100),
    Date_of_Birth DATE,
    Username VARCHAR(50),
    Password VARCHAR(200)
);

CREATE TABLE Employee (
    Employee_ID INT AUTO_INCREMENT PRIMARY KEY,
    Branch_ID INT NOT NULL,
    Last_Name VARCHAR(50),
    First_Name VARCHAR(50),
    Employee_Role VARCHAR(50) NOT NULL,
    Status VARCHAR(50),
    Username VARCHAR(50),
    Password VARCHAR(200),
    FOREIGN KEY (Branch_ID) REFERENCES Branch(Branch_ID),
    FOREIGN KEY (Employee_Role) REFERENCES Employee_Role(Employee_Role)
);

CREATE TABLE Account_Type (
    Account_Type VARCHAR(50) PRIMARY KEY,
    Interest_Rate DECIMAL(5,2) NOT NULL,
    Account_Interest_Change_Frequency VARCHAR(50) NOT NULL
);

CREATE TABLE Account (
    Account_Number INT AUTO_INCREMENT PRIMARY KEY,
    Customer_ID INT NOT NULL,
    Account_Type VARCHAR(50) NOT NULL,
    Last_Interest_Applied DATE,
    Account_Balance DECIMAL(12,2),
    Date_Opened DATE,
    Date_Closed DATE,
    Account_Status VARCHAR(50),
    FOREIGN KEY (Customer_ID) REFERENCES Customer(Customer_ID),
    FOREIGN KEY (Account_Type) REFERENCES Account_Type(Account_Type)
);

CREATE TABLE Bank_Transaction (
    Transaction_ID INT AUTO_INCREMENT PRIMARY KEY,
    Account_Number INT NOT NULL,
    Employee_ID INT NOT NULL,
    Transaction_Type VARCHAR(50),
    Amount DECIMAL(12,2),
    Transaction_Date DATE,
    FOREIGN KEY (Account_Number) REFERENCES Account(Account_Number),
    FOREIGN KEY (Employee_ID) REFERENCES Employee(Employee_ID)
);

DELIMITER //

CREATE TRIGGER set_transaction_date
BEFORE INSERT ON Bank_Transaction
FOR EACH ROW
BEGIN
    IF NEW.Transaction_Date IS NULL OR NEW.Transaction_Date = '' THEN
        SET NEW.Transaction_Date = CURRENT_DATE();
    END IF;
END//

DELIMITER ;

CREATE TABLE Loan_Type (
    Loan_Type VARCHAR(50) PRIMARY KEY,
    Interest_Rate DECIMAL(5,2),
    Loan_Term INT
);

CREATE TABLE Loan (
    Loan_ID INT AUTO_INCREMENT PRIMARY KEY,
    Customer_ID INT NOT NULL,
    Branch_ID INT NOT NULL,
    Loan_Type VARCHAR(50) NOT NULL,
    Principal_Amount DECIMAL(12,2),
    Start_Date DATE,
    End_Date DATE,
    Status VARCHAR(50),
    Approved_By INT,
    Current_Balance DECIMAL(12,2),
    Password VARCHAR(200),
    FOREIGN KEY (Customer_ID) REFERENCES Customer(Customer_ID),
    FOREIGN KEY (Branch_ID) REFERENCES Branch(Branch_ID),
    FOREIGN KEY (Loan_Type) REFERENCES Loan_Type(Loan_Type),
    FOREIGN KEY (Approved_By) REFERENCES Employee(Employee_ID)
);

CREATE TABLE Loan_Transaction (
    Loan_Transaction_ID INT AUTO_INCREMENT PRIMARY KEY,
    Loan_ID INT NOT NULL,
    Employee_ID INT NOT NULL,
    Transaction_Date DATE NOT NULL DEFAULT (CURRENT_DATE),
    Amount DECIMAL(12,2),
    Transaction_Type VARCHAR(50),
    Notes TEXT,
    FOREIGN KEY (Loan_ID) REFERENCES Loan(Loan_ID),
    FOREIGN KEY (Employee_ID) REFERENCES Employee(Employee_ID)
);

DELIMITER //

CREATE TRIGGER set_transaction_date
BEFORE INSERT ON Loan_Transaction
FOR EACH ROW
BEGIN
    IF NEW.Transaction_Date IS NULL OR NEW.Transaction_Date = '' THEN
        SET NEW.Transaction_Date = CURRENT_DATE();
    END IF;
END//

DELIMITER ;