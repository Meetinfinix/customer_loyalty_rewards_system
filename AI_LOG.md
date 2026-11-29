# AI Usage Log – Customer Loyalty Rewards System

## 1. AI Tools Used
- Tool: ChatGPT
- Purpose: Understanding requirements, planning the project, generating code examples, debugging, and preparing documentation.

## 2. Key Prompts and Interactions

| No. | Prompt / Interaction | How the Output Was Used |
|---|---|---|
| 1 | Help me understand the requirements of a Customer Loyalty Rewards System. | Used to identify the main features. |
| 2 | Suggest a suitable architecture using PHP and MySQL. | Used to plan the project structure. |
| 3 | Design database tables for customers, administrators, box codes, points, and rewards. | Used as a starting point for database design. |
| 4 | Explain how to generate unique redemption codes in PHP. | Used to plan the box-code generation feature. |
| 5 | Explain how to prevent customers from redeeming the same code twice. | Used to plan code validation and duplicate prevention. |
| 6 | Help create secure customer registration and login using PHP. | Used as a guide for authentication. |
| 7 | Explain how to manage reward requests and customer points. | Used to plan reward management. |

## 3. AI Mistakes Identified and Corrected

### Mistake 1: Storing Original Redemption Codes
- **AI suggestion:** Store the original box redemption codes directly in the database.
- **Problem identified:** If the database is exposed, original unused codes could be stolen and redeemed.
- **Correction:** Store SHA-256 hashes of redemption codes and compare hashes during redemption.

### Mistake 2: Checking Codes Without a Database Transaction
- **AI suggestion:** Check whether a code is unused and then update it in a separate database operation.
- **Problem identified:** Two requests could potentially check the same code before either request updates it.
- **Correction:** Use a database transaction and row locking during redemption to prevent concurrent duplicate use.

## 4. Verification
- AI-generated code is reviewed before being added to the project.
- Database queries are tested using MySQL.
- Forms are tested using the local WAMP server.
- Security-related functionality is checked through manual tests.

## 5. Important Note
AI was used as a development assistant. Project decisions, code review, testing, and final changes are the responsibility of the project developer.