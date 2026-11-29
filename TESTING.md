# Testing Documentation – Customer Loyalty Rewards System

## 1. Testing Environment

| Component | Details |
|---|---|
| Operating System | Windows |
| Local Server | WAMP Server |
| Backend | PHP |
| Database | MySQL |
| Database Tool | phpMyAdmin |
| Browser | Google Chrome or Firefox |

## 2. Test Cases

| Test ID | Test Description | Expected Result | Actual Result |
|---|---|---|---|
| TC01 | Open the project homepage. | Homepage loads successfully. | Not tested |
| TC02 | Register with valid customer details. | Customer account is created. | Not tested |
| TC03 | Register using an already registered mobile number. | Duplicate registration is rejected. | Not tested |
| TC04 | Log in with correct credentials. | Customer login succeeds. | Not tested |
| TC05 | Log in with an incorrect password. | Login is rejected. | Not tested |
| TC06 | Redeem a valid unused box code. | Points are added to the customer account. | Not tested |
| TC07 | Redeem the same box code again. | Duplicate redemption is rejected. | Not tested |
| TC08 | Redeem an invalid box code. | An error message is displayed. | Not tested |
| TC09 | View customer points. | Correct point balance is displayed. | Not tested |
| TC10 | Submit a reward request with enough points. | Request is created and points are deducted. | Not tested |
| TC11 | Submit a reward request without enough points. | Request is rejected. | Not tested |
| TC12 | Administrator cancels a reward request. | Request is cancelled and points are returned once. | Not tested |
| TC13 | Open an administrator page without logging in. | Access is denied or redirected to login. | Not tested |
| TC14 | Add a new reward as administrator. | Reward is saved successfully. | Not tested |
| TC15 | Log out of the customer account. | Customer session ends. | Not tested |

## 3. Security Testing
- Check that passwords are not stored as plain text.
- Check that duplicate box-code redemption is rejected.
- Check that SQL queries use prepared statements.
- Check that customers cannot access administrator pages.
- Check that customers cannot request rewards without sufficient points.
- Check that cancelled requests do not refund points more than once.

## 4. Test Results

**Current status:** Testing has not yet been performed.

After running the project, replace each `Not tested` entry in the Actual Result column with the real result, such as:
- Passed
- Failed
- Not applicable

If a test fails, record the issue and the correction made.

## 5. Conclusion

Testing will help verify that customer registration, authentication, box-code redemption, point calculation, and reward management work correctly. Final results will be added after testing the application locally using WAMP Server.