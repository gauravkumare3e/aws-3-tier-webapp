🏗️ Three-Tier Architecture Web Application on AWS

📘 Overview



This project demonstrates a Three-Tier Architecture setup on AWS, consisting of:



1.Presentation Layer (Web Tier) — Apache + PHP on EC2 instances



2.Application Layer (App Tier) — Connected through an Application Load Balancer (ALB)



3.Data Layer (Database Tier) — Amazon RDS MySQL database



The project showcases how to host a scalable, fault-tolerant, and highly available web application using AWS cloud services.



🧩 Architecture Diagram

&nbsp;                               ┌──────────────────────────┐

&nbsp;                │   Users / Web Browser    │

&nbsp;                └────────────┬─────────────┘

&nbsp;                             │

&nbsp;                             ▼

&nbsp;                ┌──────────────────────────┐

&nbsp;                │ Application Load Balancer │

&nbsp;                └────────────┬─────────────┘

&nbsp;                             │

&nbsp;       ┌─────────────────────┴──────────────────────┐

&nbsp;       │                                            │

┌──────────────────┐                       ┌──────────────────┐

│  EC2 Instance 1  │                       │  EC2 Instance 2  │

│ Apache + PHP App │                       │ Apache + PHP App │

└──────────────────┘                       └──────────────────┘

&nbsp;       │                                            │

&nbsp;       └─────────────────────┬──────────────────────┘

&nbsp;                             │

&nbsp;                             ▼

&nbsp;                ┌──────────────────────────┐

&nbsp;                │     Amazon RDS (MySQL)   │

&nbsp;                └──────────────────────────┘



🧠 Key Learnings



1.Setting up and SSH access for EC2 using key pairs.



2.Installing and configuring Apache and PHP servers.



3.Hosting and testing a PHP-based web page.



4.Creating and connecting an RDS MySQL database.



5.Setting up an Application Load Balancer (ALB) for high availability.



6.Testing failover and verifying load balancing.



⚙️ Tools \& Technologies



1.AWS EC2 — Web \& App Servers



2.AWS RDS (MySQL) — Database Layer



3.AWS Elastic Load Balancer (ALB) — Load distribution



4.PHP / Apache — Web Server setup



5.SSH / Linux Commands — Server management



6.Git \& GitHub — Version control



🚀 Steps to Deploy



1.Launch two EC2 instances (Ubuntu 22.04).



2.Install Apache and PHP on both servers.



3.Deploy your index.php and dbtest.php files.



4.Create an RDS MySQL instance and connect it with your PHP app.



5.Setup an Application Load Balancer connecting both EC2s.



6.Test load balancing and database connectivity from browser.



🧩 Folder Structure

three-tier-app/

│

├── index.php         # Homepage

├── dbtest.php        # Database test page

├── README.md         # Project documentation

└── three-tier.pem    # (private key - not uploaded to GitHub)



🌐 Outcome



1.Highly available web app across multiple EC2 instances.



2.Centralized MySQL database via RDS.



3.Seamless failover through Load Balancer.

