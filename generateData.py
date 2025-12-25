from faker import Faker
import random
import os
from datetime import timedelta
import csv

fake = Faker()
BASE_PATH = os.path.dirname(os.path.abspath(__file__))

def write_csv(filename, header, rows):
    full_path = os.path.join(BASE_PATH, filename)
    with open(full_path, "w", newline="\n", encoding="utf-8") as f: 
        writer = csv.writer(f)
        writer.writerow(header)
        writer.writerows(rows)


employee_type_rows = [
    ("Staff", "1"),
    ("Auditor", "5")
]
write_csv("employee_type.csv", ["Employee_Type", "Access_Level"], employee_type_rows)

employee_role_rows = [
    ("Teller", "Staff"),
    ("Manager", "Staff"),
    ("Loan_Officer", "Staff"),
    ("Clerk", "Staff"),
    ("Auditor", "Auditor")
]
write_csv("employee_role.csv", ["Employee_Role", "Employee_Type"], employee_role_rows)

role_names = [r[0] for r in employee_role_rows]

account_type_rows = [
    ("Savings", 1.50, "Monthly"),
    ("Checking", 0.10, "Quarterly"),
    ("Business", 1.00, "Monthly"),
    ("Student", 0.25, "Annually")
]
write_csv("account_type.csv", ["Account_Type", "Interest_Rate", "Account_Interest_Change_Frequency"], account_type_rows)

customer_rows = []
for cid in range(1, 21):
    fn = fake.first_name()
    ln = fake.last_name()
    customer_rows.append([
        cid,
        "Individual",
        fn,
        ln,
        fake.street_address(),
        fake.city(),
        fake.state_abbr(),
        "USA",
        fake.phone_number(),
        f"{fn.lower()}.{ln.lower()}@example.com",
        fake.date_of_birth(minimum_age=18, maximum_age=70),
        f"{fn.lower()}{cid}",
        f"pass{cid}"
    ])
write_csv("customer.csv", ["Customer_ID","Customer_Type","First_Name","Last_Name","Street","City","State","Nationality","Phone_Number","Email","Date_of_Birth","Username","Password"], customer_rows)

branch_rows = []
for bid in range(1, 6):
    branch_rows.append([
        bid,
        fake.company() + " Bank",
        fake.street_address(),
        fake.city(),
        fake.state_abbr(),
        fake.phone_number()
    ])
write_csv("branch.csv", ["Branch_ID","Branch_Name","Street","City","State","Phone_Number"], branch_rows)

employee_rows = []
eid_list = list(range(1, 16))
for eid in eid_list:
    fn = fake.first_name()
    ln = fake.last_name()
    employee_rows.append([
        eid,
        random.randint(1,5),  # Branch_ID
        ln,
        fn,
        random.choice(role_names),
        "Active",
        f"{fn.lower()}{eid}",
        f"pass{eid}"
    ])
write_csv("employee.csv", ["Employee_ID","Branch_ID","Last_Name","First_Name","Employee_Role","Status","Username","Password"], employee_rows)

account_rows = []
accounts = []
for acc_num in range(1001, 1021):
    cid = random.randint(1, 20)
    atype = random.choice([row[0] for row in account_type_rows])
    open_date = fake.date_between(start_date="-5y", end_date="today")
    bal = round(random.uniform(100, 5000),2)
    accounts.append(acc_num)
    account_rows.append([
        acc_num, cid, atype, open_date, bal, open_date, None, "Open"
    ])
write_csv("account.csv", ["Account_Number","Customer_ID","Account_Type","Last_Interest_Applied","Account_Balance","Date_Opened","Date_Closed","Account_Status"], account_rows)

transaction_rows = []
trans_types = ["Deposit","Withdrawal","Payment","Transfer"]
for tid in range(1,101):
    transaction_rows.append([
        tid,
        random.choice(accounts),
        random.choice(eid_list),
        random.choice(trans_types),
        round(random.uniform(10,500),2),
        fake.date_between(start_date="-2y", end_date="today")
    ])
write_csv("transaction.csv", ["Transaction_ID","Account_Number","Employee_ID","Transaction_Type","Amount","Transaction_Date"], transaction_rows)

loan_type_rows = [
    ("Home",4.5,360),
    ("Auto",3.2,60),
    ("Personal",7.5,36),
    ("Student",5.0,120)
]
write_csv("loan_type.csv", ["Loan_Type","Interest_Rate","Loan_Term"], loan_type_rows)

loan_rows = []
loans = []
loan_id = 1
for _ in range(25):
    lt = random.choice(loan_type_rows)
    start = fake.date_between(start_date="-5y", end_date="-1y")
    end = start + timedelta(days=lt[2]*30)
    principal = round(random.uniform(5000,30000),2)
    current_balance = round(principal - random.uniform(500, min(5000, principal - 0.01)), 2)

    loan_rows.append([
        loan_id,
        random.randint(1,20),  # Customer_ID
        random.randint(1,5),   # Branch_ID
        lt[0],                 # Loan_Type (VARCHAR key)
        principal,
        start,
        end,
        "Active",
        random.choice(eid_list),  # Approved_By
        current_balance,
        f"pass{loan_id}"
    ])
    loans.append(loan_id)
    loan_id += 1
write_csv("loan.csv", ["Loan_ID","Customer_ID","Branch_ID","Loan_Type","Principal_Amount","Start_Date","End_Date","Status","Approved_By","Current_Balance","Password"], loan_rows)

loan_transaction_rows = []
loan_trans_types = ["Payment","Disbursement","Interest"]
for lid in range(1,61):
    loan_transaction_rows.append([
        lid,
        random.choice(loans),
        random.choice(eid_list),
        fake.date_between(start_date="-3y", end_date="today"),
        round(random.uniform(50,2000),2),
        random.choice(loan_trans_types),
        "Generated data"
    ])
write_csv("loan_transaction.csv", ["Loan_Transaction_ID","Loan_ID","Employee_ID","Transaction_Date","Amount","Transaction_Type","Notes"], loan_transaction_rows)

print("\nAll CSV files generated successfully.\n")
