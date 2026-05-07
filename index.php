So were making a system about EPARK lol. Like the park in tagum a system that helps people borrow return bikes. 

 


My classmate said this:

@everyone good afternoon mao ni parts nato sa SE: 1&2: Krizia 3: Ate 4: ian 5: Kani sa mga naka blue bold atong unahon

This is what the format for the SE looks like:
Project Title – Group Name(Year) Page Table of Contents Title Page Acknowledgement………………………………………………………………...i Dedication......................................................................................................ii 1 Introduction A. Background of the project……………………………………………. B. Procedures and methods used during investigation………… C. List of interviews and facilitated group meetings conducted D. Overview of the Company a. Company Background………………………………………… b. Nature of the Business……………………………………….. c. Organizational Chart…………………………………………. d. Description of the Operations (Detailed)………………… E. Definition of Minimum Terms, acronyms and abbreviations........... . 2 Analysis of the current system A. Problem Definition.............................................................. B. Problem Cause-and-Effect Analysis(PIECES Framework) a. Discussions on the causes of problems and its effects C. Physical Data Flow Model……………………. ………… a. Discussions on the problems of the processes within system on the physical implementation view D. Logical Data Flow Model…………………………………. a. Discussions on the problems of the processes within system on the logical implementation view E. Context Data Flow Diagram……………………………… a. Discussions on the systemic problems F. Use Case Diagram………………….. a. Discussions on the problems on the scope of roles of the actors of the system G. Activity Diagram………………….. a. Discussion on the flow of the activities/processes H. Current Data Model: Design, Issues and concerns……………. a. Discussions on the Design, Issues and concerns of the company’s data, information, and management I. Detailed recommendations……………… 3 Purpose and Description of a New System A. Overview/Description of the Project B. Scope and Limitations………………………… B. General Objectives……………………………………… C. Specific Objectives………………………………………… D. Cost and Benefit Analysis……….. D. 1. Net Present Value(NPV)………. D. 2. Payback Period………………… 4. Proposed System Design A. System Architecture..................................................... -Discussions Project Title – Group Name(Year) Page B. Network Design(Network Topology)…………………. -Discussions B. Physical Data Flow Model……………………. ………… -Discussions C. Logical Data Flow Model…………………………………. -Discussions D. Context Data Flow Diagram……………………………… -Discussions E. Use Case Diagram………………….. -Discussions F. Activity Diagram………………… -Discussions G. Algorithm or System’s Flowchart………………………… -Discussions H. Schedule Feasibility……………………………………… H. 1. Gantt Chart with discussions………………… 5. Requirement Specifications A. HIPO(Hierarchical Input Process Output)… B. Interaction Designs B. 1. Input (Program/Module Specification)……… -with descriptions of purpose of each B. 2. Output (Report/Display Specification)………… -with descriptions of purpose of each D. Data Model and Schema(ERD and Database Schema) D. 1. Entity Relationship Diagram……………………………………….. -with discussions D. 2. Database Schema……………………. -with discussions D. 3. Normalized Table Designs……………………… -with descriptions of purpose of each D. 4. Other Database Objects(with discussions of each item) D. 4. 1. Indexes D. 4. 2. Views D. 4. 3. Stored Procedures D. 4. 4. Stored Functions D. 4. 5. Triggers E. Hardware Requirements…………………………….. F. Software Requirements ………………………………… G. Network Requirements……………………………….. H. Other Facilities…………………………………………………… I. Initial Cost Estimates………………………………………………. 6 Testing and Deployment Plan/Design 7 Program Source Code…………………………………………………. 8 User’s Manual…………………………………………………………… 9 Appendices A. Bibliography……………………………………………………. …… B. Certifications……………………………………………………….... i. Company………………………………………………………. Project Title – Group Name(Year) Page C. Pictorials/Evidences…………………………………………………. 10 Curriculum Vitae………………………………………………………… 11 List of Figures and Tables……………………………………………. Revised: Feb. 8, 2024 Note: Use MS Word Table of Content Generator for this.

THIS IS OUR rentabike SO FAR


 
 Republic of the Philippines
   University of Southeastern Philippines
College of Teacher Education and Technology
Tagum-Mabini Campus

RentaBike

AN INFORMATION SYSTEM PROJECT PROPOSAL FOR
IT 228 SOFTWARE ENGINEERING 1

Submitted to:
Archie Cenas
IT 213 Instructor



 Submitted by:
Amon, Krizia Faye C.
Cagadas, Crystal Maria
Florida, Adrian P.
Salada, Trixy D.



February 2026
CHAPTER 1
         INTRODUCTION
A.	Background of  the project
The Energy Park bicycle area is among the most frequently visited and rented in the park, where manual rental processes cause significant delays during peak hours. To address this, RentaBike is proposed as a QR-based bicycle rental and inventory management system that automates the entire rental process, from tracking borrower information and monitoring bicycle availability to calculating fees and generating rental reports. 
B.	Procedures and methods used during the investigation 
We conducted interviews with the personnel managing bicycle rentals to understand their daily workflow and how they currently track rentals and fees. They shared that manually recording borrower information and calculating rental fees causes significant delays and consumes a considerable amount of their time. Through these interviews, we clearly identified the problem, which led us to design and develop RentaBike, a QR-based bicycle rental and inventory management system. 
C.	List of interviews and facilitated group meetings conducted 
[add pic here]
D.	Overview of the Company 
a. Company Background………………………………………… 
b. Nature of the Business……………………………………….. 
c. Organizational Chart…………………………………………. 
d. Description of the Operations (Detailed)………………… 


E.	Definition of Minimum Terms, acronyms, and abbreviations 


•	RentaBike - A proposed system for managing bicycle rentals and inventory through QR code technology. 
•	QR Code (Quick Response Code) - A scannable code assigned to each bicycle that prompts the rental form when scanned.
•	Rental Form - A digital form prompted when a bicycle's QR code is scanned, used to record the borrower's name, ID photo, rental duration, and payment.
•	Overtime - The period in which a borrower exceeds their rented time, subject to penalty fees.
•	Inventory -A record of all bicycles, including their quantity, model, make, and current status.
•	Status - The current condition of a bicycle, whether Available, Rented, or Under Maintenance.
•	Admin - The authorized personnel responsible for managing and monitoring the RentaBike system.
•	Borrower - A visitor who rents a bicycle through the RentaBike system.



 CHAPTER 2
                                              ANALYSIS OF THE CURRENT SYSTEM


A.	Problem Definition
The bicycle rental process in the Energy Park area faces several problems that affect the quality of service it provides to its customers. The process of renting bicycles is slow because it relies on manual recording of borrower information and handwritten calculation of rental fees, which causes significant delays, especially during peak hours. Personnel struggle to keep up with the volume of transactions, consuming a considerable amount of their time on tasks that could otherwise be automated. These issues result in long wait times and inefficient monitoring of bicycle availability, making it difficult to serve customers promptly and accurately track rental records and fees. 
B.	Problem Cause-and-Effect Analysis(PIECES Framework) 
The PIECES framework (Performance, Information, Economics, Control, Efficiency, Service) is used to analyze the causes and effects of the challenges in the current manual system managed by the Energy Park bicycle rental area. The following outlines the issues identified in each category: 
a. Discussions on the causes of problems and its effects 
CATEGORY	PROBLEM	CAUSE	EFFECT
Performance	Delayed rental processing and difficulty tracking rentals, especially during peak hours. 	Reliance on manual recording of borrower information and handwritten fee calculation slows down the rental process and makes tracking difficult. 	Long wait times for customers and slower service delivery during high-demand periods. 
Information	Inaccurate or incomplete rental records. 	Human error in manually recording borrower details and rental fees. 	Difficulties in accessing and acquiring reliable data, leading to disputes and missing rental information. 

Economics	Storing rental records physically requires continuous use of paper and storage materials. 	Manual rental logging relies on paper-based logbooks to record borrower information and transactions. 	Increases operational costs due to continuous spending on supplies and limits available storage space. 
Control	No real-time tracking of

 bicycle availability and rental duration. 	Staff cannot 
simultaneously entertain customers and monitors which bicycles are rented, returned, or overdue. 	Bicycles may go 
unaccounted for, and overdue rentals may go unnoticed, resulting in lost revenue and unavailability for new customers. 
Efficiency	Staff spend excessive time on repetitive manual tasks such as recording, calculating, and monitoring rentals. 	The entire rental process is done manually with no automation for fee calculation or time tracking. 	Productivity decreases as staff are occupied 
with paperwork instead of focusing on customer service. 
Service	Customers experience inconvenience due to slow and disorganized rental processing. 	The lack of a digital system results in slow transactions and no reliable way to monitor rental status and availability. 	Customer dissatisfaction increases due to long wait times, fee miscalculations, and a lack of transparency in the rental process. 

Table 2.1 - PIECES Framework of RentaBike
C.	 Physical Data Flow Model
 a. Discussions on the problems of the processes within system on the physical implementation view
Below is the current physical data flow model of the bicycle rental area at the Energy Park. This model illustrates the manual processes used to monitor bike rentals. A physical data flow diagram (DFD) represents how data actually moves through the current system in the real world, identifying the specific people, procedures, and physical storage involved in the existing manual workflow. 
 
Figure  2.1 - Physical Data Flow Diagram of the current system

The Physical Data Flow Diagram (Figure 2.1) illustrates the current manual workflow of the Energy Park bicycle rental area in handling bicycle rentals and recording transactions. The process begins when a borrower submits a rental request, which is manually accepted by the personnel (Process 1.0). Once accepted, the borrower's details and ID are manually recorded (Process 2.0), and the information is stored in the logbook. However, this process is entirely manual and lacks automated monitoring, making it prone to human error and delays.
After recording the borrower's details, the personnel manually collect the advance payment based on the requested duration (Process 3.0), which is then recorded in the logbook. The personnel then proceed to manually monitor the rental duration of the borrowed bicycle (Process 4.0). During this process, the personnel updates the duration status and tracks the start time of the rental. Once the borrower returns the bicycle, the return time is recorded, and the personnel manually check for overtime and collect any applicable fees (Process 5.0). The completed transaction is then recorded in the logbook, and the return and rental confirmation is provided back to the borrower.
D.	Logical Data Flow Model
a. Discussions on the problems of the processes within system on the logical implementation view 
The logical data flow model of the bicycle rental area at the Energy Park illustrates the manual processes involved in bicycle rentals. This model shows the business processes without including technical details and demonstrates how the current manual rental operation works, highlighting the issues and delays caused by the lack of an automated system. 
 
Figure 2.2 - Logical Data Flow Diagram of the current system
The Logical Data Flow Diagram (Figure 2.2) illustrates the current manual workflow of the bicycle rental process at the Energy Park in handling bicycle rentals and calculating fees. The process begins when a borrower submits a rental request, which is manually accepted by personnel (Process 1.0). Once the request is accepted, personnel manually record the borrower's details and ID onto paper forms, which are then stored in the rental records (Process 2.0). Unlike an automated system, this process is prone to incomplete entries, illegible handwriting, and human error.
After recording the borrower's details, personnel manually calculate the rental fee based on the duration and payment provided (Process 3.0), which is then written into the rental records. Personnel then manually monitor the rental duration of each borrowed bicycle (Process 4.0). During this process, personnel must individually check each rental to determine whether the borrower has completed or exceeded their rental period, making it difficult to track multiple rentals simultaneously. Once the rental duration is complete, the return time is noted, and personnel manually compute the final fees, including any applicable overtime charges (Process 5.0). The completed transaction is then recorded in the rental records, and the return and payment details are provided back to the borrower.


E.	 Context Data Flow Diagram

                                
                          Figure 2.3 -  Context Data Flow Diagram of the current system


The Context Data Flow Diagram (Figure 2.3) presents a high-level representation of how the current manual rental system interacts with its primary users. The diagram identifies two key roles involved in the process: the Borrower and Personnel. The Borrower initiates the rental process by submitting a rental request along with their borrower details and ID. These inputs are received by the Current Rental System, which processes them and returns the bicycle return and fees, as well as the ID return and payment settlement to the borrower upon completion of the transaction.
On the other hand, personnel serve as a hands-on supervisory role in the current system. They provide rental logs and receive time and fee calculations from the system, and are responsible for manually tracking ongoing rentals and computing the necessary charges. Personnel also receive logbook reports, which serve as the primary record of all rental transactions. This reliance on manual logging and paper-based records makes it difficult to efficiently monitor multiple rentals simultaneously and increases the risk of errors and delays.
Overall, this diagram outlines the key data flows and boundaries of the current rental system. It demonstrates how the system serves as a central point for managing rental requests, borrower information, fee calculation, and record keeping. While the diagram reflects the current operational structure, it also highlights the inefficiencies of the manual process, such as dependence on logbooks, manual computation, and the lack of real-time monitoring, which the proposed system aims to address.










F.  Use Case Diagram
 
       Figure 2.4 -  Use Case Diagram of the current system

The Use Case Diagram (Figure 2.4) presents the roles and responsibilities of the two primary actors involved in the current manual bicycle rental process: the Borrower and Personnel.
The Borrower participates in three use cases: renting a bicycle, providing identification, and processing the return. These actions reflect the borrower's direct involvement in initiating and completing the rental transaction. However, since the current system is entirely manual, the borrower has no way to verify fee calculations or track their rental duration, which can lead to confusion and disputes over charges.
Personnel, on the other hand, carry a heavier workload, being responsible for maintaining records, tracking rental status, processing payments and fees, and generating reports. All of these tasks are performed manually, requiring personnel to individually monitor each rental, compute fees by hand, and update the logbook for every transaction. This heavy reliance on manual effort increases the likelihood of errors, delays, and inconsistencies in recordkeeping.
These role limitations highlight the inefficiencies of the current system and underscore the need for an automated solution that clearly defines and streamlines the responsibilities of each actor, reduces manual workload, and ensures more accurate and efficient rental operations.














F.	Activity Diagram 
            Figure 2.5 -  Activity Diagram of the current system
The process begins when the borrower approaches the rental area and submits a bicycle rental request, which Personnel manually accept. The borrower then provides their personal details and ID, which Personnel records by hand and logs into the logbook. Once recorded, Personnel collects the advanced payment and releases the bicycle to the borrower. Upon returning the bicycle, Personnel manually check whether the rental period has been exceeded. If no overtime is detected, the borrower confirms rental completion, and the process ends. If overtime is identified, Personnel manually calculates the applicable penalty and records the completed transaction, after which the borrower confirms the rental completion and pays the remaining charges to close the process. This workflow highlights the heavily manual nature of the current rental system, where Personnel must individually manage every step of the process, increasing the risk of errors and delays, particularly when handling multiple rentals simultaneously. 
G.	Current Data Model: Design, Issues, and concerns
a. Discussions on the design, issues, and concerns of the company’s data, information, and management 
(tba mag interview pa)
H.	Detailed recommendations 
We present the following recommendations to address the identified issues and support the shift toward RentaBike, a QR Code-Based Bicycle Rental and Inventory Management System for the Energy Park bicycle rental area. This proposal aims to address the concerns raised in the problem definition, PIECES framework, data flow models, use case diagram, activity diagram, and current data model, thereby making the system more organized, reliable, and easier to manage.
1. Automate the Bicycle Rental Process Using QR Code Technology
•	Objective: Replace the manual recording of borrower information with an automated QR-based rental form to eliminate delays and reduce human error during peak hours.
•	Action: Develop a QR code-based rental system where each bicycle is assigned a unique QR code. When scanned, the system automatically prompts a digital rental form that captures the borrower's name, ID photo, rental duration, and payment details, which are then stored in a centralized database.
•	Benefit: Significantly reduces transaction time, eliminates illegible or incomplete paper records, and allows personnel to process multiple rentals quickly and accurately.

2. Implement Automated Fee Calculation and Overtime Penalty Monitoring
•	Objective: Remove the reliance on manual, handwritten fee computation that causes miscalculations and disputes between borrowers and personnel.
•	Action: Integrate an automated fee calculation feature into the system that computes rental fees based on the selected duration and payment provided. The system should also automatically detect overtime and apply the corresponding penalty fees once the rental period is exceeded.
•	Benefit: Eliminates fee miscalculations, reduces disputes, and ensures consistent and transparent billing for every rental transaction.
3. Enable Real-Time Bicycle Availability and Rental Duration Tracking
•	Objective: Address the lack of real-time monitoring that causes bicycles to go unaccounted for and overdue rentals to go unnoticed.
•	Action: Develop a real-time monitoring dashboard accessible to the admin that displays the current status of all bicycles, whether Available, Rented, or Under Maintenance, along with the live rental duration of all ongoing transactions. The system should flag overdue rentals automatically.
•	Benefit: Allows personnel to simultaneously monitor all rentals without manual checking, prevents revenue loss from unnoticed overdue rentals, and ensures bicycle availability is always up to date.
4. Centralize Rental Records and Generate Digital Reports
•	Objective: Eliminate the dependency on paper-based logbooks that increase operational costs and make record retrieval slow and unreliable.
•	Action: Store all rental transactions, borrower information, and fee records in a centralized digital database. Include a report generation feature that allows the admin to view, filter, and export rental history and transaction summaries.
•	Benefit: Reduces paper and storage costs, improves data accuracy and accessibility, and enables faster retrieval of rental records for review or dispute resolution.
5. Implement Secure User Authentication and Privacy Controls
•	Objective: Ensure that only authorized personnel can access and manage the rental system and its stored data.
•	Action: Integrate a secure admin login system with role-based access controls. Additionally, implement an automatic deletion of borrower ID photos from the system once the rental transaction is fully completed to protect borrower privacy.
•	Benefit: Strengthens data security, prevents unauthorized access to sensitive borrower information, and ensures compliance with privacy standards.

CHAPTER 3
PURPOSE AND DESCRIPTION OF A NEW SYSTEM

A. Overview/Description of the Project
            RentaBike is a QR Code-Based Bicycle Rental and Inventory Management System designed to modernize and automate the bicycle rental operations at the Energy Park bicycle area. By integrating QR code technology, automated fee calculation, real-time availability tracking, and centralized record management into a unified system, RentaBike aims to eliminate the inefficiencies of manual rental processes, reduce transaction delays during peak hours, and improve the overall rental experience for both customers and personnel.
       The system addresses current challenges such as:
•	Slow manual recording of borrower information causes significant delays, especially during peak hours.
•	Manual fee calculations that lead to miscalculations and delays.
•	The lack of real-time bicycle availability monitoring makes it difficult to track which units are rented, available, or in maintenance.
•	Paper-based logbooks increase operational costs and make record retrieval slow and unreliable.
Scope and Limitations
Scope
•	QR Code-Based Rental Process - The system allows renting bicycles by scanning a unique QR code assigned to each bicycle unit, capturing borrower details digitally.
•	Automated Fee Calculation - The system automatically computes rental fees based on duration and applies overtime penalty fees when the rental period is exceeded.
•	Real-Time Bicycle Availability Tracking - In the admin part, it displays the current status of all bicycles (Available, Rented, Under Maintenance) and monitors live rental durations.
•	Centralized Rental Records and Report Generation - All rental transactions, borrower information, and fee records are stored in a centralized database with options to view, filter, and export reports.
•	Secure User Authentication - Role-based access control ensures only authorized personnel can access and manage the system and its stored data.

Limitations
•	The system is intended for the Energy Park bicycle rental area only.
•	A stable internet connection is required for the system to function.
•	The system has no offline mode and must be used online.
•	Third-party payment gateway integration is not included in the initial version.
•	Real-time email or push notifications are not included in the initial version.
•	The system does not cover maintenance scheduling or repair tracking of bicycles.

C. General Objectives
           To develop RentaBike, a QR Code-Based Bicycle Rental and Inventory Management System, that automates and streamlines the bicycle rental operations at the Energy Park bicycle area by eliminating manual processes, reducing transaction delays, and providing real-time monitoring of bicycle availability and rental records. This will help improve service delivery, support accurate fee computation, and promote secure, reliable, and efficient management of the bicycle rental area. 

Specific Objectives:
•	Automate the Bicycle Rental Process - To develop a QR code-based rental system where each bicycle is assigned a unique QR code to eliminate manual recording of borrower information and reduce delays during peak hours.
•	Implement Automated Fee Calculation - Integrate an automated fee computation feature that calculates rental fees. 
•	Integrate Penalty Monitoring - Implement an automated penalty monitoring feature that tracks parking duration and applies penalty fees for vehicles that exceed the allotted parking period. 
•	Enable Real-Time Parking Slot Monitoring - To develop a real-time dashboard that displays the current status of all parking slots and automatically flags overdue parking sessions.
•	Centralize Parking Records with Report Generation - To store all parking transactions and fee records in a centralized database with a feature for viewing, filtering, and exporting parking history.
•	Implement Secure User Authentication - To integrate a role-based login system that restricts system access to authorized personnel only.

CHAPTER 5
REQUIREMENT SPECIFICATION
A. HIPO (Hierarchical Input Process Output)
           	This collection of HIPO (Hierarchy Input Process Output) diagrams illustrates the structured, role-based workflow of the RentaBike at Energy Park, Tagum City. It allows users to borrow bicycles through the system interface, ensuring that each transaction is securely processed, recorded, and thoroughly monitored for efficient and reliable rental management.
 
           	The management of the bike rental operations is organized into three hierarchical roles. The staff serves as the frontline operator, responsible for handling day-to-day transactions such as registering customers, verifying borrower information, scanning QR codes for bike borrowing and returns, monitoring rental time, and updating the status and condition of bicycles.
 
The Admin oversees the overall system operations, including managing staff accounts, maintaining the bike inventory, assigning QR codes, monitoring rental activities, generating reports, and reviewing system logs and customer feedback to ensure efficient and secure service.
 
 
 

Figure 5.1 - Hierarchical Input Process Output of RentaBike Admin



 

Figure 5.2 - Hierarchical Input Process Output of RentaBike Staff

B. Interaction Designs
      	B. 1. Input (Program/Module Specification)

 
Figure 5.2.1 - Login Page
The login page is where the system verifies authentication of the current user.


 
Figure 5.2.2 - Staff Management Page
This is where the administrator adds, edits, and deletes accounts of system operators. They can also search for existing user records.

 
Figure 5.2.3 -Add Staff Modal
This is the modal for adding a new staff member, the admin can assign roles and set status.

 
Figure 5.2.4 -Edit Staff Modal
This is the modal for editing staff accounts. The fields are pre-filled and the changes will be instantly applied after confirmation.

 
Figure 5.2.5 -Delete Staff Confirmation Modal
This is the confirmation modal for deleting staff accounts. This is to ensure that the records will not be deleted by accident and to safeguard the staff accounts.
 
Figure 5.2.6 -Bike Inventory Page
This is the page for bike inventory where the admin can add bicycle information, as well as search, edit and delete them.

 
Figure 5.2.7 -Edit Staff Modal
This is the modal for adding a bike record. The admin can set the current status and condition of the bike.
 
Figure 5.2.8 - Edit Bike Modal
This is the modal for editing bike records. The fields are pre-filled and the changes will be instantly applied after confirmation.

 
Figure 5.2.9 -Delete Bike Confirmation Modal
This is the confirmation modal for deleting bike records. This is to ensure that any information will not be deleted by accident and to safeguard the inventory information.

B. 2. Output (Report/Display Specification) 
 
Figure 5.2.10 -Dashboard Page
This is the dashboard of the system where a summary of necessary information is displayed.
 
Figure 5.2.11 -Staff Management Page
In staff management, the list of staff accounts can be seen along with each of their necessary information.

 
Figure 5.2.12 - Bike Inventory Page
In bike inventory, the list of bicycle records can be seen along with each of their necessary information.

 
Figure 5.2.13 - Bike QR Code
When the QR Code icon of a bike is clicked, the QR code will show where the user can download or print it for scanning.

 
Figure 5.2.14 - Reports and Analytics Page
This page shows the total revenue, total rentals, total unique customers, and average rental duration. Graphs are also provided for easier visualization of trends and peak hours.

 
Figure 5.2.15 - Activity Logs Page
This page shows the activities occurred during the system operation. It can be filtered by activity, time, and type of user.

C. Data Model and Schema (ERD and Database Schema)

C.1 Entity Relationship Diagram

 
Figure 5.3.1 - Entity Relationship Diagram for Proposed System
The RentaBike system is built around nine interrelated entities that together support the full lifecycle of a QR-based bicycle rental operation. At the top of the hierarchy sit two user roles: the Admin and Staff. The Admin is the system's primary authority — responsible for creating and managing staff accounts, generating reports, and performing high-level system actions that are all tracked in the activity log. Staff members, who are created and overseen by the Admin, serve as the frontline operators handling the actual rental transactions day to day.
The Bicycle entity is central to the operation. Each bicycle is registered in the system with a unique QR code, along with its model, make, and current status — whether it is Available, Rented, or Under Maintenance. When a visitor wants to rent a bike, they are recorded as a Borrower, capturing their full name and a reference to their ID photo. For privacy, that photo reference is cleared from the system once the rental is fully completed.
The Rental entity is the core transaction record of the system. It ties together the Borrower, the Bicycle being rented, and the Staff member who processed the transaction. It records the start and end times of the rental, the computed duration, the base rental fee, any overtime charges, the total amount due, and the current status of the rental. If a borrower exceeds their allotted rental period, an Overtime record is created and linked to that rental, capturing how many hours were exceeded and the corresponding penalty fee. Not every rental will have an overtime record — only those where the borrower returned the bicycle late.
Every rental is also linked to a Payment record, which tracks how much was collected, whether the payment is settled or pending, and generates a reference for the digital receipt given to the borrower. This one-to-one relationship ensures that every completed rental has a clear and traceable financial record.
Finally, the system supports two administrative-level entities. The Report entity is linked to the Admin and stores generated summaries covering total rentals, revenue, and the time period of the report — supporting the weekly, monthly, and yearly financial views described in the system. The Activity Log records every significant action performed by either an Admin or a Staff member, including a user type field to distinguish between the two roles, making it useful for auditing and system monitoring.

C.2  Database Schema
The database schema of the Bicycle Rental Management System was designed to efficiently manage bicycle rentals, payments, overtime records, administrative functions, and activity monitoring within the system. The schema consists of several interconnected tables, namely admin, staff, bicycle, borrower, rental, overtime, payment, reports, and activity_log, each serving a specific purpose in the application. The admin and staff tables manage user accounts and system personnel, while the bicycle table stores information about the bicycles available for rental, including their QR codes, status, and condition. The rental table acts as the central transaction table that connects borrowers, bicycles, and staff through foreign keys, allowing the system to record rental transactions, rental duration, fees, and rental status. Additionally, the payment and overtime tables are linked to the rental table to separately manage payment transactions and overtime penalties, reducing redundancy and improving data organization.

CREATE TABLE admin (
    admin_id      INT             PRIMARY KEY AUTO_INCREMENT,
    username      VARCHAR(100)    NOT NULL UNIQUE,
    password_hash VARCHAR(255)    NOT NULL,
    full_name     VARCHAR(150)    NOT NULL,
    email         VARCHAR(150)    NOT NULL UNIQUE,
    created_at    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE staff (
    staff_id      INT             PRIMARY KEY AUTO_INCREMENT,
    admin_id      INT             NOT NULL,
    username      VARCHAR(100)    NOT NULL UNIQUE,
    password_hash VARCHAR(255)    NOT NULL,
    full_name     VARCHAR(150)    NOT NULL,
    role          VARCHAR(50)     NOT NULL,
    status        VARCHAR(30)     NOT NULL DEFAULT 'active',
    created_at    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_staff_admin
        FOREIGN KEY (admin_id) REFERENCES admin (admin_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE bicycle (
    bike_id       INT             PRIMARY KEY AUTO_INCREMENT,
    qr_code       VARCHAR(100)    NOT NULL UNIQUE,
    model         VARCHAR(100)    NOT NULL,
    make          VARCHAR(100)    NOT NULL,
    status        VARCHAR(30)     NOT NULL DEFAULT 'available',
    condition     VARCHAR(30)     NOT NULL DEFAULT 'good',
    created_at    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bicycle (
    bike_id       INT             PRIMARY KEY AUTO_INCREMENT,
    qr_code       VARCHAR(100)    NOT NULL UNIQUE,
    model         VARCHAR(100)    NOT NULL,
    make          VARCHAR(100)    NOT NULL,
    status        VARCHAR(30)     NOT NULL DEFAULT 'available',
    condition     VARCHAR(30)     NOT NULL DEFAULT 'good',
    created_at    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE rental (
    rental_id            INT             PRIMARY KEY AUTO_INCREMENT,
    borrower_id          INT             NOT NULL,
    bike_id              INT             NOT NULL,
    staff_id             INT             NOT NULL,
    start_time           DATETIME        NOT NULL,
    end_time             DATETIME        NULL,
    rental_duration_hrs  DECIMAL(8, 2)   NULL,
    base_fee             DECIMAL(10, 2)  NOT NULL DEFAULT 0.00,
    overtime_fee         DECIMAL(10, 2)  NOT NULL DEFAULT 0.00,
    total_fee            DECIMAL(10, 2)  NOT NULL DEFAULT 0.00,
    status               VARCHAR(30)     NOT NULL DEFAULT 'active',

    CONSTRAINT fk_rental_borrower
        FOREIGN KEY (borrower_id) REFERENCES borrower (borrower_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT fk_rental_bicycle
        FOREIGN KEY (bike_id) REFERENCES bicycle (bike_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT fk_rental_staff
        FOREIGN KEY (staff_id) REFERENCES staff (staff_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE overtime (
    overtime_id   INT             PRIMARY KEY AUTO_INCREMENT,
    rental_id     INT             NOT NULL,
    overtime_hrs  DECIMAL(8, 2)   NOT NULL DEFAULT 0.00,
    penalty_fee   DECIMAL(10, 2)  NOT NULL DEFAULT 0.00,
    recorded_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_overtime_rental
        FOREIGN KEY (rental_id) REFERENCES rental (rental_id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE payment (
    payment_id        INT             PRIMARY KEY AUTO_INCREMENT,
    rental_id         INT             NOT NULL,
    amount_paid       DECIMAL(10, 2)  NOT NULL,
    payment_status    VARCHAR(30)     NOT NULL DEFAULT 'pending',
    paid_at           DATETIME        NULL,
    digital_receipt_ref VARCHAR(255)  NULL,

    CONSTRAINT fk_payment_rental
        FOREIGN KEY (rental_id) REFERENCES rental (rental_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE reports (
    report_id     INT             PRIMARY KEY AUTO_INCREMENT,
    admin_id      INT             NOT NULL,
    report_type   VARCHAR(100)    NOT NULL,
    period_start  DATE            NOT NULL,
    period_end    DATE            NOT NULL,
    total_rentals INT             NOT NULL DEFAULT 0,
    total_revenue DECIMAL(12, 2)  NOT NULL DEFAULT 0.00,
    generated_at  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_reports_admin
        FOREIGN KEY (admin_id) REFERENCES admin (admin_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);
CREATE TABLE activity_log (
    log_id        INT             PRIMARY KEY AUTO_INCREMENT,
    user_id       INT             NOT NULL,
    user_type     VARCHAR(30)     NOT NULL,   -- 'admin' | 'staff'
    action        VARCHAR(150)    NOT NULL,
    timestamp     DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    details       TEXT            NULL
);

C. 3  Normalized Table Designs
	Figure 5.4.1 illustrates the database schema for the RentaBike system normalized to the First Normal Form (1NF). The primary goal of 1NF is to eliminate repeating groups and ensure that all data within a table is atomic—meaning each column contains only indivisible values. Furthermore, every table must possess a single, uniquely identifying primary key to enforce record uniqueness.

 
Figure 5.4.1 - First Normal Form (1NF) of RentaBike
First Normal Form (1NF) ensures that all tables contain atomic or single-valued attributes and do not contain repeating groups or multivalued fields. In addition, each table must have a unique primary key to uniquely identify every record. All tables—including admin, staff, bicycle, borrower, rental, overtime, payment, reports, and activity_log—satisfy the requirements of 1NF because each table contains a primary key (such as admin_id, staff_id, bike_id, borrower_id, rental_id, payment_id, report_id, and log_id) and all attributes store atomic values only. Examples of these atomic attributes include username, full_name, model, status, start_time, amount_paid, report_type, and action.
After satisfying the requirements of 1NF, the database schema was further normalized into Second Normal Form (2NF), as shown in Figure 5.4.2. Second Normal Form builds upon 1NF by removing partial dependencies, ensuring that every non-key attribute depends entirely on the primary key. 

 
Figure 5.4.2 - Second Normal Form (2NF) of RentaBike

In the RentaBike System, related entities such as borrowers, bicycles, staff, payments, overtime records, and reports were separated into their own dedicated tables. For example, borrower information depends only on borrower_id, bicycle information depends only on bike_id, and payment details depend only on payment_id. This decomposition reduces data redundancy, improves consistency, and prevents update, insertion, and deletion anomalies within the database system.

C. 4 Other Database Objects (with discussions of each item)
C.4.1. Indexes
The indexes implemented in the RentaBike System were created to improve database performance, optimize query execution, and speed up data retrieval operations. Indexes such as idx_rental_borrower, idx_rental_bike, and idx_rental_staff were added to the rental table to accelerate searches and joins involving borrowers, bicycles, and staff during rental transactions. Similarly, idx_overtime_rental and idx_payment_rental enhance the efficiency of retrieving overtime and payment records associated with a specific rental transaction. The idx_reports_admin and idx_staff_admin indexes improve the performance of queries involving administrative relationships, particularly when generating reports or managing staff accounts. Additionally, the composite index idx_actlog_user on the activity_log table enables faster filtering and tracking of user activities based on both user_id and user_type. Overall, these indexes reduce query processing time, improve system responsiveness, and support efficient handling of large amounts of transactional data within the system.

CREATE INDEX idx_rental_borrower  ON rental      (borrower_id);
CREATE INDEX idx_rental_bike      ON rental      (bike_id);
CREATE INDEX idx_rental_staff     ON rental      (staff_id);
CREATE INDEX idx_overtime_rental  ON overtime    (rental_id);
CREATE INDEX idx_payment_rental   ON payment     (rental_id);
CREATE INDEX idx_reports_admin    ON reports     (admin_id);
CREATE INDEX idx_staff_admin      ON staff       (admin_id);
CREATE INDEX idx_actlog_user      ON activity_log (user_id, user_type);

C.4.2 Views
The database views in the RentaBike system were created to simplify data retrieval and improve monitoring and reporting operations. The vw_active_rentals view displays all ongoing rentals, including borrower, bicycle, staff details, elapsed time, and overtime status for real-time tracking. The vw_rental_history view stores complete rental, payment, and overtime records for transaction review and reporting. The vw_bicycle_inventory view shows bicycle availability and the current borrower of rented bicycles to support inventory management. The vw_revenue_summary view summarizes completed rentals, total revenue, overtime fees, and average rental duration for financial analysis, while the vw_staff_activity_log view records staff and admin activities to support system monitoring and accountability.

CREATE OR REPLACE VIEW vw_active_rentals AS
SELECT
    r.rental_id,
    r.start_time,
    TIMESTAMPDIFF(MINUTE, r.start_time, NOW()) AS elapsed_minutes,
    r.rental_duration_hrs,
    r.base_fee,
    r.overtime_fee,
    r.total_fee,
    b.borrower_id,
    b.full_name                 AS borrower_name,
    bk.bike_id,
    bk.qr_code,
    bk.model                   AS bike_model,
    bk.make                    AS bike_make,
    s.staff_id,
    s.full_name                AS staff_name,
    s.role                     AS staff_role,
    -- Flag rental as overdue if elapsed time exceeds the agreed duration
    CASE
        WHEN TIMESTAMPDIFF(MINUTE, r.start_time, NOW()) >
             (r.rental_duration_hrs * 60)
        THEN 'overdue'
        ELSE 'on_time'
    END AS overtime_status
FROM rental r
JOIN borrower b  ON r.borrower_id = b.borrower_id
JOIN bicycle  bk ON r.bike_id     = bk.bike_id
JOIN staff    s  ON r.staff_id    = s.staff_id
WHERE r.status = 'active';

CREATE OR REPLACE VIEW vw_rental_history AS
SELECT
    r.rental_id,
    r.start_time,
    r.end_time,
    r.rental_duration_hrs,
    r.base_fee,
    r.overtime_fee,
    r.total_fee,
    r.status                    AS rental_status,
    b.full_name                 AS borrower_name,
    bk.qr_code,
    bk.model                   AS bike_model,
    bk.make                    AS bike_make,
    s.full_name                AS staff_name,
    p.payment_id,
    p.amount_paid,
    p.payment_status,
    p.paid_at,
    p.digital_receipt_ref,
    ot.overtime_hrs,
    ot.penalty_fee
FROM rental r
JOIN borrower b  ON r.borrower_id  = b.borrower_id
JOIN bicycle  bk ON r.bike_id      = bk.bike_id
JOIN staff    s  ON r.staff_id     = s.staff_id
LEFT JOIN payment  p  ON p.rental_id  = r.rental_id
LEFT JOIN overtime ot ON ot.rental_id = r.rental_id;

CREATE OR REPLACE VIEW vw_bicycle_inventory AS
SELECT
    bk.bike_id,
    bk.qr_code,
    bk.model,
    bk.make,
    bk.status,
    bk.condition,
    bk.created_at,
    -- Show who is currently renting this bike, if applicable
    r.rental_id                 AS current_rental_id,
    b.full_name                AS current_borrower,
    r.start_time               AS rental_started_at,
    r.rental_duration_hrs      AS agreed_duration_hrs
FROM bicycle bk
LEFT JOIN rental   r ON r.bike_id     = bk.bike_id
                     AND r.status     = 'active'
LEFT JOIN borrower b ON b.borrower_id = r.borrower_id;

CREATE OR REPLACE VIEW vw_revenue_summary AS
SELECT
    DATE(r.start_time)          AS rental_date,
    COUNT(r.rental_id)          AS total_rentals,
    SUM(r.base_fee)             AS total_base_fees,
    SUM(r.overtime_fee)         AS total_overtime_fees,
    SUM(r.total_fee)            AS total_revenue,
    AVG(r.rental_duration_hrs)  AS avg_duration_hrs,
    COUNT(DISTINCT r.borrower_id) AS unique_borrowers
FROM rental r
WHERE r.status = 'completed'
GROUP BY DATE(r.start_time);

CREATE OR REPLACE VIEW vw_staff_activity_log AS
SELECT
    al.log_id,
    al.user_id,
    al.user_type,
    al.action,
    al.timestamp,
    al.details,
    CASE al.user_type
        WHEN 'admin' THEN a.full_name
        WHEN 'staff' THEN s.full_name
        ELSE 'Unknown'
    END AS actor_name,
    CASE al.user_type
        WHEN 'admin' THEN 'Administrator'
        WHEN 'staff' THEN s.role
        ELSE 'Unknown'
    END AS actor_role
FROM activity_log al
LEFT JOIN admin a ON al.user_type = 'admin' AND al.user_id = a.admin_id
LEFT JOIN staff s ON al.user_type = 'staff' AND al.user_id = s.staff_id
ORDER BY al.timestamp DESC;

C.4.3 Stored Procedures
The stored procedures in the RentaBike system were developed to automate major system operations and ensure accurate, secure, and organized transaction processing. The sp_open_rental procedure handles the creation of new rental transactions by registering borrowers, calculating rental fees, recording payments, updating bicycle status, and logging the activity. The sp_close_rental procedure manages the completion of rentals by computing actual rental duration, detecting overtime penalties, updating payments, releasing bicycles, clearing borrower ID references for privacy, and recording the transaction in the activity log. Meanwhile, the sp_generate_report procedure automates the generation of rental and revenue reports within a specified period for administrative monitoring. The sp_update_bike_status procedure allows administrators or staff to update the status and condition of bicycles while maintaining activity records for accountability. Lastly, the sp_manage_staff procedure simplifies staff account management by handling the addition, updating, and deactivation of staff accounts. Overall, these stored procedures help improve efficiency, maintain data consistency, and reduce manual processing within the RentaBike system.
CREATE PROCEDURE sp_open_rental (
    IN  p_full_name    VARCHAR(150),
    IN  p_id_photo_ref VARCHAR(255),
    IN  p_bike_id      INT,
    IN  p_staff_id     INT,
    IN  p_duration_hrs DECIMAL(8,2),
    IN  p_amount_paid  DECIMAL(10,2),
    OUT p_rental_id    INT
)
BEGIN
    DECLARE v_borrower_id INT;
    DECLARE v_base_fee    DECIMAL(10,2);
    DECLARE v_now         DATETIME DEFAULT NOW();

    -- Guard: ensure bike is available
    IF fn_is_bike_available(p_bike_id) = 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Bicycle is not available for rental.';
    END IF;

    -- Create borrower record
    INSERT INTO borrower (full_name, id_photo_id, registered_at)
    VALUES (p_full_name, p_id_photo_ref, v_now);

    SET v_borrower_id = LAST_INSERT_ID();

    -- Calculate base fee using the shared function
    SET v_base_fee = fn_compute_rental_fee(p_duration_hrs);

    -- Open rental record
    INSERT INTO rental (
        borrower_id, bike_id, staff_id,
        start_time, rental_duration_hrs,
        base_fee, overtime_fee, total_fee,
        status
    ) VALUES (
        v_borrower_id, p_bike_id, p_staff_id,
        v_now, p_duration_hrs,
        v_base_fee, 0.00, v_base_fee,
        'active'
    );

    SET p_rental_id = LAST_INSERT_ID();

    -- Record the advance payment (pending full settlement)
    INSERT INTO payment (rental_id, amount_paid, payment_status, paid_at)
    VALUES (p_rental_id, p_amount_paid, 'pending', v_now);

    -- Mark bicycle as rented
    UPDATE bicycle
    SET status = 'rented'
    WHERE bike_id = p_bike_id;

    -- Audit log
    INSERT INTO activity_log (user_id, user_type, action, timestamp, details)
    VALUES (
        p_staff_id, 'staff',
        'OPEN_RENTAL',
        v_now,
        CONCAT('Rental #', p_rental_id, ' opened for borrower: ', p_full_name,
               ' | Bike ID: ', p_bike_id,
               ' | Duration: ', p_duration_hrs, ' hrs',
               ' | Base Fee: ', v_base_fee)
    );
END$$

CREATE PROCEDURE sp_close_rental (
    IN p_rental_id     INT,
    IN p_staff_id      INT,
    IN p_extra_payment DECIMAL(10,2)
)
BEGIN
    DECLARE v_bike_id         INT;
    DECLARE v_borrower_id     INT;
    DECLARE v_start_time      DATETIME;
    DECLARE v_agreed_hrs      DECIMAL(8,2);
    DECLARE v_actual_hrs      DECIMAL(8,2);
    DECLARE v_overtime_hrs    DECIMAL(8,2);
    DECLARE v_base_fee        DECIMAL(10,2);
    DECLARE v_penalty_fee     DECIMAL(10,2) DEFAULT 0.00;
    DECLARE v_total_fee       DECIMAL(10,2);
    DECLARE v_existing_paid   DECIMAL(10,2);
    DECLARE v_now             DATETIME DEFAULT NOW();

    -- Fetch rental details
    SELECT bike_id, borrower_id, start_time, rental_duration_hrs, base_fee
    INTO   v_bike_id, v_borrower_id, v_start_time, v_agreed_hrs, v_base_fee
    FROM   rental
    WHERE  rental_id = p_rental_id AND status = 'active';

    IF v_bike_id IS NULL THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'No active rental found with that ID.';
    END IF;

    -- Compute actual rental duration
    SET v_actual_hrs = ROUND(TIMESTAMPDIFF(MINUTE, v_start_time, v_now) / 60.0, 4);

    -- Check for overtime
    SET v_overtime_hrs = v_actual_hrs - v_agreed_hrs;

    IF v_overtime_hrs > 0 THEN
        SET v_penalty_fee = fn_compute_overtime_penalty(v_overtime_hrs);

        -- Record overtime entry
        INSERT INTO overtime (rental_id, overtime_hrs, penalty_fee, recorded_at)
        VALUES (p_rental_id, v_overtime_hrs, v_penalty_fee, v_now);
    END IF;

    -- Calculate total fee
    SET v_total_fee = v_base_fee + v_penalty_fee;

    -- Close rental record
    UPDATE rental
    SET end_time           = v_now,
        rental_duration_hrs = v_actual_hrs,
        overtime_fee       = v_penalty_fee,
        total_fee          = v_total_fee,
        status             = 'completed'
    WHERE rental_id = p_rental_id;

    -- Settle payment
    SELECT amount_paid INTO v_existing_paid
    FROM payment
    WHERE rental_id = p_rental_id
    LIMIT 1;

    UPDATE payment
    SET amount_paid    = v_existing_paid + p_extra_payment,
        payment_status = 'settled',
        paid_at        = v_now
    WHERE rental_id = p_rental_id;

    -- Release bicycle
    UPDATE bicycle
    SET status = 'available'
    WHERE bike_id = v_bike_id;

    -- Clear ID photo reference for borrower privacy
    UPDATE borrower
    SET id_photo_id = NULL
    WHERE borrower_id = v_borrower_id;

    -- Audit log
    INSERT INTO activity_log (user_id, user_type, action, timestamp, details)
    VALUES (
        p_staff_id, 'staff',
        'CLOSE_RENTAL',
        v_now,
        CONCAT('Rental #', p_rental_id, ' closed',
               ' | Actual hrs: ', v_actual_hrs,
               ' | Overtime hrs: ', GREATEST(v_overtime_hrs, 0),
               ' | Penalty: ', v_penalty_fee,
               ' | Total Fee: ', v_total_fee)
    );
END$$

CREATE PROCEDURE sp_generate_report (
    IN  p_admin_id     INT,
    IN  p_report_type  VARCHAR(100),
    IN  p_period_start DATE,
    IN  p_period_end   DATE,
    OUT p_report_id    INT
)
BEGIN
    DECLARE v_total_rentals INT           DEFAULT 0;
    DECLARE v_total_revenue DECIMAL(12,2) DEFAULT 0.00;

    -- Aggregate completed rentals in the period
    SELECT
        COUNT(rental_id),
        IFNULL(SUM(total_fee), 0.00)
    INTO
        v_total_rentals,
        v_total_revenue
    FROM rental
    WHERE status    = 'completed'
      AND DATE(start_time) BETWEEN p_period_start AND p_period_end;

    -- Store the report
    INSERT INTO reports (
        admin_id, report_type,
        period_start, period_end,
        total_rentals, total_revenue,
        generated_at
    ) VALUES (
        p_admin_id, p_report_type,
        p_period_start, p_period_end,
        v_total_rentals, v_total_revenue,
        NOW()
    );

    SET p_report_id = LAST_INSERT_ID();

    -- Audit log
    INSERT INTO activity_log (user_id, user_type, action, timestamp, details)
    VALUES (
        p_admin_id, 'admin',
        'GENERATE_REPORT',
        NOW(),
        CONCAT('Report #', p_report_id, ' | Type: ', p_report_type,
               ' | Period: ', p_period_start, ' to ', p_period_end,
               ' | Rentals: ', v_total_rentals,
               ' | Revenue: ', v_total_revenue)
    );
END$$

CREATE PROCEDURE sp_update_bike_status (
    IN p_bike_id   INT,
    IN p_status    VARCHAR(30),
    IN p_condition VARCHAR(30),
    IN p_user_id   INT,
    IN p_user_type VARCHAR(30)
)
BEGIN
    DECLARE v_old_status    VARCHAR(30);
    DECLARE v_old_condition VARCHAR(30);

    SELECT status, `condition`
    INTO   v_old_status, v_old_condition
    FROM   bicycle
    WHERE  bike_id = p_bike_id;

    UPDATE bicycle
    SET status      = p_status,
        `condition` = p_condition
    WHERE bike_id = p_bike_id;

    INSERT INTO activity_log (user_id, user_type, action, timestamp, details)
    VALUES (
        p_user_id, p_user_type,
        'UPDATE_BIKE_STATUS',
        NOW(),
        CONCAT('Bike ID: ', p_bike_id,
               ' | Status: ', v_old_status, ' → ', p_status,
               ' | Condition: ', v_old_condition, ' → ', p_condition)
    );
END$$

CREATE PROCEDURE sp_manage_staff (
    IN  p_action        VARCHAR(20),
    IN  p_staff_id      INT,
    IN  p_admin_id      INT,
    IN  p_username      VARCHAR(100),
    IN  p_password_hash VARCHAR(255),
    IN  p_full_name     VARCHAR(150),
    IN  p_role          VARCHAR(50),
    IN  p_status        VARCHAR(30),
    OUT p_out_staff_id  INT
)
BEGIN
    IF p_action = 'add' THEN
        INSERT INTO staff (admin_id, username, password_hash, full_name, role, status)
        VALUES (p_admin_id, p_username, p_password_hash, p_full_name, p_role, 'active');

        SET p_out_staff_id = LAST_INSERT_ID();

        INSERT INTO activity_log (user_id, user_type, action, timestamp, details)
        VALUES (p_admin_id, 'admin', 'ADD_STAFF', NOW(),
                CONCAT('Added staff: ', p_full_name, ' (', p_username, ') | Role: ', p_role));

    ELSEIF p_action = 'update' THEN
        UPDATE staff
        SET full_name     = p_full_name,
            password_hash = IF(p_password_hash IS NOT NULL, p_password_hash, password_hash),
            role          = p_role,
            status        = p_status
        WHERE staff_id = p_staff_id;

        SET p_out_staff_id = p_staff_id;

        INSERT INTO activity_log (user_id, user_type, action, timestamp, details)
        VALUES (p_admin_id, 'admin', 'UPDATE_STAFF', NOW(),
                CONCAT('Updated staff ID: ', p_staff_id, ' | Name: ', p_full_name,
                       ' | Role: ', p_role, ' | Status: ', p_status));

    ELSEIF p_action = 'deactivate' THEN
        UPDATE staff
        SET status = 'inactive'
        WHERE staff_id = p_staff_id;

        SET p_out_staff_id = p_staff_id;

        INSERT INTO activity_log (user_id, user_type, action, timestamp, details)
        VALUES (p_admin_id, 'admin', 'DEACTIVATE_STAFF', NOW(),
                CONCAT('Deactivated staff ID: ', p_staff_id));

    ELSE
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Invalid action. Use: add | update | deactivate';
    END IF;
END$$

C.4.4 Stored Functions
The stored functions in the RentaBike system were created to simplify reusable calculations and validation processes within the database. The fn_compute_rental_fee function automatically calculates the rental fee based on the rental duration while enforcing a minimum rental period. The fn_compute_overtime_penalty function computes overtime charges by applying a fixed penalty rate and rounding up excess rental hours to ensure accurate billing. Meanwhile, the fn_is_bike_available function checks whether a bicycle is currently available before allowing a rental transaction to proceed. Overall, these stored functions improve consistency, reduce repetitive calculations, and support efficient processing of rental operations within the system.

CREATE FUNCTION fn_compute_rental_fee (p_duration_hrs DECIMAL(8,2))
RETURNS DECIMAL(10,2)
DETERMINISTIC
BEGIN
    DECLARE v_rate_per_hour DECIMAL(10,2) DEFAULT 60.00;
    DECLARE v_min_hours     DECIMAL(8,2)  DEFAULT 1.00;

    -- Enforce minimum rental period
    IF p_duration_hrs < v_min_hours THEN
        SET p_duration_hrs = v_min_hours;
    END IF;

    RETURN ROUND(p_duration_hrs * v_rate_per_hour, 2);
END$$

CREATE FUNCTION fn_compute_overtime_penalty (p_overtime_hrs DECIMAL(8,2))
RETURNS DECIMAL(10,2)
DETERMINISTIC
BEGIN
    DECLARE v_penalty_rate DECIMAL(10,2) DEFAULT 30.00;

    IF p_overtime_hrs <= 0 THEN
        RETURN 0.00;
    END IF;

    -- Round up partial hours
    RETURN ROUND(CEILING(p_overtime_hrs) * v_penalty_rate, 2);
END$$

CREATE FUNCTION fn_is_bike_available (p_bike_id INT)
RETURNS TINYINT(1)
READS SQL DATA
BEGIN
    DECLARE v_status VARCHAR(30);

    SELECT status INTO v_status
    FROM bicycle
    WHERE bike_id = p_bike_id
    LIMIT 1;

    RETURN IF(v_status = 'available', 1, 0);
END$$

C.4.5 Triggers
The triggers in the RentaBike system were implemented to automate important database actions and maintain data consistency during rental operations. The trg_validate_bike_availability trigger ensures that only available bicycles can be rented, while trg_set_bike_rented automatically updates the bicycle status to rented once a rental transaction is created. The trg_release_bike trigger automatically marks bicycles as available again and clears borrower ID photo references after a rental is completed to support privacy protection. Meanwhile, the trg_sync_rental_fees_overtime_insert and trg_sync_rental_fees_overtime_update triggers automatically update rental overtime fees and total fees whenever overtime records are inserted or modified. The trg_log_payment_settlement trigger records settled payments into the activity log for auditing purposes, while the trg_block_staff_delete trigger prevents the deletion of staff members who still have associated rental records. Overall, these triggers help automate system processes, improve data integrity, and reduce manual intervention within the RentaBike system.

CREATE TRIGGER trg_validate_bike_availability
BEFORE INSERT ON rental
FOR EACH ROW
BEGIN
    DECLARE v_bike_status VARCHAR(30);
 
    SELECT status INTO v_bike_status
    FROM bicycle
    WHERE bike_id = NEW.bike_id;
 
    IF v_bike_status != 'available' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Cannot create rental: bicycle is not available.';
    END IF;
END$$

CREATE TRIGGER trg_set_bike_rented
AFTER INSERT ON rental
FOR EACH ROW
BEGIN
    UPDATE bicycle
    SET status = 'rented'
    WHERE bike_id = NEW.bike_id;
END$$
 

CREATE TRIGGER trg_release_bike
AFTER UPDATE ON rental
FOR EACH ROW
BEGIN
    -- Only fire when status transitions to 'completed'
    IF NEW.status = 'completed' AND OLD.status != 'completed' THEN
 
        -- Release bicycle
        UPDATE bicycle
        SET status = 'available'
        WHERE bike_id = NEW.bike_id;
 
        -- Clear borrower ID photo for privacy
        UPDATE borrower
        SET id_photo_id = NULL
        WHERE borrower_id = NEW.borrower_id;
 
    END IF;
END$$

CREATE TRIGGER trg_sync_rental_fees_overtime_insert
AFTER INSERT ON overtime
FOR EACH ROW
BEGIN
    UPDATE rental
    SET overtime_fee = NEW.penalty_fee,
        total_fee    = base_fee + NEW.penalty_fee
    WHERE rental_id = NEW.rental_id;
END$$

CREATE TRIGGER trg_sync_rental_fees_overtime_update
AFTER UPDATE ON overtime
FOR EACH ROW
BEGIN
    UPDATE rental
    SET overtime_fee = NEW.penalty_fee,
        total_fee    = base_fee + NEW.penalty_fee
    WHERE rental_id = NEW.rental_id;
END$$

CREATE TRIGGER trg_log_payment_settlement
AFTER UPDATE ON payment
FOR EACH ROW
BEGIN
    IF NEW.payment_status = 'settled' AND OLD.payment_status != 'settled' THEN
        INSERT INTO activity_log (user_id, user_type, action, timestamp, details)
        VALUES (
            0, 'system',
            'PAYMENT_SETTLED',
            NOW(),
            CONCAT('Payment #', NEW.payment_id,
                   ' settled for Rental #', NEW.rental_id,
                   ' | Amount: ', NEW.amount_paid)
        );
    END IF;
END$$

CREATE TRIGGER trg_block_staff_delete
BEFORE DELETE ON staff
FOR EACH ROW
BEGIN
    DECLARE v_rental_count INT;
 
    SELECT COUNT(*) INTO v_rental_count
    FROM rental
    WHERE staff_id = OLD.staff_id;
 
    IF v_rental_count > 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Cannot delete staff: they have associated rental records. Deactivate instead.';
    END IF;
END$$
 
 
DELIMITER ;


D. Hardware Requirements
•	Processor (CPU):
o	Minimum: Dual-core 2.0 GHz
o	Recommended: Intel Core i3/i5 or AMD Ryzen 3/5


•	Memory (RAM):
o	Minimum: 4 GB RAM
o	Recommended: 8 GB RAM


•	Storage:
o	Minimum: 128 GB SSD
o	Recommended: 512 GB SSD


•	Network Interface:
o	Minimum: Stable internet connection (Wi-Fi or Ethernet)
o	Recommended: Fiber internet connection for faster system access


•	Backup Storage:
o	Minimum: External HDD (500 GB+)
o	Recommended: Cloud backup or external storage redundancy


•	Power Supply:
o	Minimum: AVR or Surge Protector
o	Recommended: UPS (Uninterruptible Power Supply)


•	Peripherals:
o	Desktop computer or laptop
o	QR Code scanner or smartphone camera
o	Monitor, keyboard, and mouse
o	Printer (optional for reports and QR codes)

E. Software Requirements
•	Operating System:
o	Windows 10/11
o	OR Ubuntu Desktop 20.04/22.04 LTS


•	Web Server Software:
o	Apache HTTP Server
o	OR XAMPP/Laragon (for local deployment)


•	Database Management System (DBMS):
o	MySQL 8.0 or higher


•	Backend Technologies:
o	PHP 8.x
o	OR Python (Django/Flask)
o	OR Node.js (Express)


•	Frontend Technologies:
o	HTML5, CSS3, JavaScript
o	Optional: Bootstrap for responsive interface design


•	Browser Compatibility:
o	Google Chrome (latest version)
o	Microsoft Edge (latest version)


•	QR Code Tools:
o	npm QR Code Generator
o	QR Code Scanner Application or device camera


•	Security Tools & Protocols:
o	SSL Certificate (HTTPS)
o	Password hashing and authentication system
o	Firewall software (Windows Defender Firewall or UFW)


•	Other Development Tools:
o	Git for version control
o	Visual Studio Code (recommended IDE)
o	MySQL Workbench or phpMyAdmin for database management

F. Network Requirements
•	Internet Connectivity:
o	Stable internet connection for accessing the web-based rental system
o	Minimum: 5 Mbps upload/download
o	Recommended: 20 Mbps or higher for multiple users


•	Local Area Network (LAN):
o	Wi-Fi or Ethernet connection for admin and staff devices
o	Recommended: Gigabit Ethernet for stable server connection


•	Firewall Configuration:
o	Allow HTTP (Port 80) and HTTPS (Port 443) traffic
o	Use Windows Defender Firewall or UFW for network protection


•	IP Addressing:
o	Dynamic IP for client devices
o	Static IP recommended for the main system computer or server


•	DNS Configuration:
o	Local network configuration for intranet access
o	Optional domain setup for online/public access


•	Network Security:
o	WPA2/WPA3 encryption for wireless networks
o	Secure login authentication for admin and staff accounts
o	Regular database backup and monitoring for data protection

G. Other Facilities
The RentaBike system includes additional features designed to improve bicycle rental management and user experience:
•	The system provides a user-friendly interface for managing bicycle rentals, monitoring rental durations, and tracking bicycle availability in real time
•	 It also includes reporting and analytics tools that summarize rental transactions, total revenue, overtime fees, and rental trends to support better operational monitoring and decision-making.
•	Furthermore, role-based access control is implemented to provide secure access for administrators and staff while protecting sensitive borrower and transaction information. 
•	QR code support is also integrated to simplify bicycle identification and speed up the rental process.

H. Initial Cost Estimates
The estimated initial costs for implementing the RentaBike system, presented in Philippine Peso (PHP), are as follows:
•	System development and setup: ₱80,000 – ₱150,000
•	Hardware and equipment (computers, QR code printing/scanning devices, networking): ₱40,000 – ₱80,000
•	Software and development tools: ₱10,000 – ₱25,000
•	Internet setup and networking: ₱5,000 – ₱15,000
•	Initial training and documentation: ₱10,000 – ₱20,000
•	Maintenance and support for the first year: ₱20,000 – ₱40,000
•	Total estimated initial cost: ₱165,000 – ₱330,000

REFERENCES 
[1] V. D. Dokania, M. Sevak, D. D. Patel, and P. Barve. 2020. QR code based smart parking system. Int. Res. J. Eng. Technol. (IRJET) 7, 8 (2020), 1227–1230. Retrieved September 27, 2025 from https://www.researchgate.net/publication/343426593_QR_Code_Based_Smart_Parkin g_System 
[2] R. Rajput and S. Sharma. 2025. QR code-based billing for vehicle parking. Int. Res. J. Mod. Eng. Technol. Sci. 7, 4 (Apr. 2025). Retrieved September 27, 2025 from https://www.irjmets.com/uploadedfiles/paper//issue_4_april_2025/71897/final/fin_irj mets1744270051.pdf 
[3] A. I. Luzuriaga, G. D. A. De Groot, J. E. Cortez, N. U. Babanto, and M. C. Ejusa. 2025. Parking occupant management system using QR code solutions with AES algorithm. Am. J. Smart Technol. Sol. 4, 2 (2025), 49–56. https://doi.org/10.54536/ajsts.v4i2.4717
 [4] S. J. M. R. Schulz, V. A. Montalbo III, A. C. Dua Jr., and R. S. Pangantihon Jr. 2020. Automated parking management and monitoring system at University of Mindanao, Matina campus. Int. J. Adv. Trends Comput. Sci. Eng. 9, 5 (Sept.–Oct. 2020), 9117–9124. https://doi.org/10.30534/ijatcse/2020/318952020


So THIS IS THE LATEST UPDATE THE OTHER DAY FROM OUR teacher

Good morning Class..About sa inyo LE sa AIM and SE. Again, ang sa AIM is ang LE1 - docu is deadline ugma puhon, 5pm. icheck nako na and give some recommendations if needed. Ibalik nako next week for revision ninyo then submit ninyo balik next week gihapon. Ang format ani is same sa IM nato. I-ingun nako balik, ang LE1 is actually katong sa IM ninyo, mao na to kay system proposal design man to nga subject. This sem, AIM na, system implementation na and presentation so ang LE1 mao tong sa IM. i-refine lang ninyo based sa ako requirements system specially sa database nga part(with the application of views, indexes, TRs, SPs, SFs, events, logs). With these, mausab ang architecture sa inyo system kay dili na direct ang in system mo-interact sa table sa sa kani na(views, indexes, TRs, SPs, SFs, events, logs). Ang inyo ERD pud need pud to i-revise tong naa sa IM ninyo. This is the main purpose of LE1 sa AIM. Ang sa SE, LE1 - system design(docu), ang format is katong sa SE(chapt.1-11 but 1-6 lang sa ron kay design pa). ang chapter 6 is system testing na. need pud submit ugma kay i-check pa nako then i-revise pa ninyo. mao to ako ingun sa inyo sa previous sessions nato nga you have to start working on your LE1 na sa SE1 kay mao tuyo ani SE1(LE1-System design) ang SE2 is implementation sa design(coding, etc.) I was expecting nga you started working on your LE1 these past months mao nagdeadline ko ugma.
From my classmate:

Wa nabay ireport ang uban diri og atimanon na minor? Because mao ni akong gi himo na makabuang na sched sakong sarili: After reporting OS - AIM, ERD, PAPER If makaya human gabie - FIX database part and bugs sa code Friday (toms) - Adto nlng epark, interview and get organizational charts and company info - Claude Ai prototype rq in chapter 6 - Fix few errors sa other chapter - PASA
And now I need to make a prototype. Like I need to make a mock system. From the info here, my suggestion was that we make a prototype so my thought was like I could make u make a system, for PHONES btw, and then upload it to github pages and use it, with cam scan and everything but OFC it has no database for the qr yet, we just want to show the people in EPARK how it could work.


Also, what other things do I need to do?? Please tell me….

