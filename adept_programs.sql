-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 03, 2025 at 09:59 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `adept_programs`
--
CREATE DATABASE IF NOT EXISTS `adept_programs` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `adept_programs`;

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `course_id` int(11) NOT NULL,
  `course_name` varchar(255) NOT NULL,
  `pdf_filename` varchar(255) DEFAULT NULL,
  `course_description` text NOT NULL,
  `duration_id` int(11) NOT NULL,
  `fee_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`course_id`, `course_name`, `pdf_filename`, `course_description`, `duration_id`, `fee_id`) VALUES
(1, 'New Manager Bootcamp', 'New_Manager_Bootcamp.pdf', 'Essential skills for transitioning into a management role.', 1, 4),
(2, 'Leadership Essentials for Emerging Leaders', NULL, 'Developing core leadership qualities like vision, influence, and emotional intelligence.', 6, 5),
(3, 'Strategic Thinking & Execution for Managers', NULL, 'Developing strategic foresight, planning, and translating strategy into actionable plans.', 6, 5),
(4, 'Performance Management & Appraisal Excellence', NULL, 'Setting goals, providing feedback, and conducting impactful performance reviews.', 3, 4),
(5, 'Coaching & Mentoring Skills for Managers', NULL, 'Techniques for developing team members, fostering growth, and building coaching relationships.', 2, 3),
(6, 'Change Management Leadership', NULL, 'Leading teams through organizational change, managing resistance, and fostering adaptability.', 3, 4),
(7, 'Building & Leading High-Performing Teams', NULL, 'Team dynamics, stages of team development, fostering collaboration, and conflict resolution.', 6, 5),
(8, 'Remote & Hybrid Team Management Mastery', NULL, 'Strategies for leading, engaging, and ensuring productivity in distributed work environments.', 2, 4),
(9, 'Situational Leadership® Application Workshop', NULL, 'Applying different leadership styles based on team member development levels.', 2, 3),
(10, 'Ethical Leadership & Decision Making', NULL, 'Frameworks for ethical decision-making and building a culture of integrity.', 2, 4),
(11, 'Advanced Communication & Interpersonal Skills', NULL, 'Active listening, assertive communication, building rapport, and effective questioning.', 3, 3),
(12, 'Presentation Skills & Public Speaking Mastery', NULL, 'Structuring compelling presentations, managing nerves, and engaging audiences effectively.', 2, 3),
(13, 'Negotiation & Influence Strategies', NULL, 'Principled negotiation, win-win outcomes, and persuasion techniques.', 2, 4),
(14, 'Conflict Resolution & Mediation Techniques', NULL, 'Understanding conflict styles, de-escalation, and facilitating resolutions.', 2, 3),
(15, 'Difficult Conversations & Constructive Feedback', NULL, 'Frameworks for delivering and receiving challenging feedback and managing emotions.', 1, 2),
(16, 'Cross-Cultural Communication & Collaboration', NULL, 'Understanding cultural nuances and adapting communication styles for inclusive teams.', 2, 3),
(17, 'Business Writing & Professional Communication', NULL, 'Clarity, conciseness, tone, email etiquette, and report writing.', 3, 2),
(18, 'Networking & Relationship Building', NULL, 'Strategies for building and maintaining professional networks and leveraging connections.', 2, 2),
(19, 'Facilitation Skills for Effective Meetings', NULL, 'Designing agendas, managing group dynamics, and achieving meeting objectives.', 1, 2),
(20, 'Storytelling for Business Impact', NULL, 'Crafting and delivering compelling narratives to influence, inspire, and communicate ideas.', 1, 3),
(21, 'Time Management & Personal Productivity', NULL, 'Prioritization techniques, managing distractions, delegation, and using productivity tools.', 2, 2),
(22, 'Stress Management & Resilience Building', NULL, 'Identifying stressors, coping mechanisms, mindfulness techniques, and building mental toughness.', 1, 1),
(23, 'Emotional Intelligence (EQ) for Success', NULL, 'Understanding and managing one\'s own emotions and influencing the emotions of others.', 3, 4),
(24, 'Critical Thinking & Problem-Solving Skills', NULL, 'Analytical thinking, root cause analysis, creative problem-solving, and decision-making.', 3, 4),
(25, 'Decision-Making Under Pressure', NULL, 'Techniques for making sound judgments in high-stakes, time-sensitive situations.', 2, 5),
(26, 'Developing a Growth Mindset & Adaptability', NULL, 'Embracing challenges, learning from failures, and fostering continuous development.', 2, 2),
(27, 'Personal Branding & Professional Presence', NULL, 'Defining your unique value, managing your online reputation, and projecting confidence.', 2, 3),
(28, 'Goal Setting & Achievement Strategies', NULL, 'SMART goals, action planning, motivation techniques, and tracking progress effectively.', 1, 1),
(29, 'Creativity & Innovation in the Workplace', NULL, 'Fostering creative thinking, brainstorming techniques, and implementing innovative ideas.', 3, 4),
(30, 'Mindfulness & Well-being at Work', NULL, 'Practices for reducing stress, improving focus, and enhancing overall well-being.', 1, 1),
(31, 'Financial Acumen for Non-Financial Managers', NULL, 'Understanding financial statements, budgeting basics, cost control, and key metrics.', 3, 5),
(32, 'Project Management Essentials', NULL, 'Core project management concepts, lifecycle, planning, and execution basics.', 6, 4),
(33, 'Customer Service Excellence', NULL, 'Understanding customer needs, managing expectations, and building long-term loyalty.', 2, 3),
(34, 'Introduction to Business Strategy', NULL, 'Understanding market dynamics, competitive positioning, and strategic planning.', 3, 4),
(35, 'Data Analysis & Interpretation for Managers', NULL, 'Basic data literacy, interpreting charts, and using data to inform decisions.', 3, 5),
(36, 'Business Process Improvement Fundamentals', NULL, 'Identifying inefficiencies, process mapping, and implementing improvements.', 3, 4),
(37, 'Innovation & Design Thinking Workshop', NULL, 'Applying design thinking principles to solve complex problems and develop solutions.', 2, 5),
(38, 'Understanding Digital Transformation', NULL, 'Key digital technologies, business model disruption, and managing digital change.', 2, 4),
(39, 'Sales & Business Development Essentials', NULL, 'Understanding the sales process and effective client communication for non-sales roles.', 2, 3),
(40, 'Supply Chain & Operations Management Basics', NULL, 'Understanding key concepts in supply chain, logistics, and operational efficiency.', 6, 4),
(41, 'Diversity, Equity, & Inclusion (DEI) Leadership', NULL, 'Creating inclusive workplaces, managing diverse teams, and mitigating bias.', 2, 3),
(42, 'Crisis Management & Communication', NULL, 'Planning for crises, effective communication, and post-crisis recovery.', 2, 5),
(43, 'Talent Acquisition & Retention Strategies', NULL, 'Effective interviewing, onboarding, and employee engagement.', 3, 4),
(44, 'Managing Organizational Politics & Influence', NULL, 'Understanding power dynamics, building alliances, and navigating networks ethically.', 2, 3),
(45, 'Train the Trainer Program', NULL, 'Developing facilitation & training skills for designing and delivering effective sessions.', 6, 5),
(46, 'Budgeting & Financial Forecasting for Managers', NULL, 'Developing departmental budgets, forecasting, and variance analysis.', 3, 5),
(47, 'Legal & HR Essentials for Managers', NULL, 'Understanding key employment laws, HR policies, and managing legal risks.', 2, 4),
(48, 'Building a Customer-Centric Culture', NULL, 'Strategies for embedding customer focus throughout an organization.', 3, 4),
(49, 'Advanced Problem-Solving (Six Sigma Intro)', NULL, 'In-depth problem-solving methodologies and root cause analysis.', 6, 5),
(50, 'HR Fundamentals for Non-HR Professionals', NULL, 'An overview of the HR function, key responsibilities, and legal considerations for managers and team leads.', 2, 3),
(51, 'The Full-Cycle Recruitment Process', NULL, 'From job posting and sourcing to interviewing, offering, and hiring top talent.', 3, 4),
(52, 'Behavioral & Competency-Based Interviewing', NULL, 'Techniques to conduct structured interviews that predict job performance and assess cultural fit.', 2, 4),
(53, 'Sourcing & Talent Attraction Strategies', NULL, 'Modern techniques for finding passive candidates, using social media, and building a talent pool.', 3, 4),
(54, 'Onboarding & Employee Orientation Excellence', NULL, 'Designing effective onboarding programs that improve employee retention and time-to-productivity.', 1, 2),
(55, 'Compensation & Benefits Administration Basics', NULL, 'Understanding salary structures, incentive plans, benefits packages, and market benchmarking.', 3, 4),
(56, 'Employee Relations & Labor Law Essentials', NULL, 'Managing workplace conflict, conducting investigations, and understanding key employment laws.', 2, 5),
(57, 'Workforce Planning & Talent Analytics', NULL, 'Using data to forecast talent needs, identify skill gaps, and make strategic HR decisions.', 6, 5),
(58, 'Performance Management Systems & Processes', NULL, 'Developing and implementing fair and effective performance appraisal and feedback systems.', 3, 4),
(59, 'Building a Robust Talent Pipeline', NULL, 'Proactive strategies for identifying and nurturing future leaders and key talent within the organization.', 3, 4),
(60, 'Succession Planning & Leadership Development', NULL, 'Identifying high-potential employees and creating development plans to ensure leadership continuity.', 6, 5),
(61, 'Employee Engagement & Retention Strategies', NULL, 'Measuring and improving employee morale, motivation, and loyalty to reduce turnover.', 2, 4),
(62, 'Diversity, Equity, & Inclusion (DEI) in HR', NULL, 'Strategies for creating inclusive hiring processes, equitable policies, and a diverse workplace culture.', 2, 3),
(63, 'HR Technology (HRIS) & Digital HR Transformation', NULL, 'Understanding and leveraging Human Resource Information Systems (HRIS) and other digital tools to automate HR.', 3, 4),
(64, 'Employer Branding & Talent Marketing', NULL, 'Creating and promoting a compelling employer brand to attract and retain top candidates.', 2, 3),
(65, 'Comprehensive Project Management Bootcamp', NULL, 'Course Goal: To equip participants with a thorough understanding and practical application of project management principles, processes, tools, and techniques, enabling them to effectively manage projects from initiation through closure.\r\n\r\nLearning Objectives:\r\n- Define and articulate core project management concepts and the standard project lifecycle.\r\n- Develop a robust Project Charter to formally authorize a project.\r\n- Identify, analyze, and plan engagement strategies for diverse project stakeholders.\r\n- Elicit, document, and manage project requirements effectively.\r\n- Create a detailed Work Breakdown Structure (WBS) to define project scope.\r\n- Develop realistic project schedules using techniques like CPM and Gantt charts.\r\n- Estimate project costs accurately and establish a comprehensive project budget.\r\n- Plan for project quality, resources, communications, and risk.\r\n- Effectively lead project execution, manage project teams, and control performance using techniques like Earned Value Management (EVM).\r\n- Implement an integrated change control process and formally close out projects.\r\n- Understand the fundamental differences between traditional (Waterfall) and Agile methodologies.\r\n\r\nTarget Audience:\r\nAspiring or new project managers, project team members, functional managers, and professionals from any industry seeking a comprehensive understanding of project management.\r\n\r\nPrerequisites:\r\nNone formally required. However, some prior exposure to project environments or teamwork is beneficial.\r\n\r\nTeaching Methodology:\r\nA blend of interactive lectures, group exercises, practical case studies, project simulations, and Q&A sessions.\r\n\r\nMaterials Provided:\r\nComprehensive course manual, a toolkit of project management templates, case study documents, and a Certificate of Completion.\r\n\r\n--- DETAILED DAY-BY-DAY CURRICULUM ---\r\n\r\nDay 1: Project Management Framework & Project Initiation\r\n- Module 1: Introduction to Project Management (Projects vs. Operations, Triple Constraint, Process Groups, Knowledge Areas, Role of the PM).\r\n- Module 2: Project Initiation (Developing the Project Charter, Business Case, SMART Objectives, Stakeholder Identification & Analysis).\r\n\r\nDay 2: Project Planning – Scope, Schedule, and Stakeholder Engagement\r\n- Module 3: Planning Project Scope Management (Collecting Requirements, Defining Scope, Creating the Work Breakdown Structure (WBS) and WBS Dictionary).\r\n- Module 4: Planning Project Schedule Management (Defining Activities, Sequencing, Estimating Durations, Critical Path Method (CPM), Gantt Charts).\r\n- Module 5: Planning Stakeholder Engagement (Advanced Stakeholder Analysis, Developing Engagement Strategies).\r\n\r\nDay 3: Project Planning – Cost, Quality, Resources, and Communications\r\n- Module 6: Planning Project Cost Management (Estimating Costs, Determining the Budget, Cost Baseline).\r\n- Module 7: Planning Project Quality Management (Defining Standards & Metrics, Cost of Quality).\r\n- Module 8: Planning Project Resource Management (Estimating Resources, RACI Charts, Resource Leveling).\r\n- Module 9: Planning Project Communications Management (Developing the Communications Matrix).\r\n\r\nDay 4: Project Planning – Risk, Procurement, Integration & Starting Execution\r\n- Module 10: Planning Project Risk Management (Identifying Risks, Qualitative & Quantitative Analysis, Planning Risk Responses, Risk Register).\r\n- Module 11: Planning Project Procurement Management (Make-or-Buy Decisions, Contract Types, Statement of Work).\r\n- Module 12: Planning Project Integration Management (Developing the integrated Project Management Plan).\r\n- Module 13: Introduction to Project Execution (Directing Work, Managing Knowledge, Leading the Team, Conflict Resolution).\r\n\r\nDay 5: Project Monitoring & Controlling, Closing, and Agile Overview\r\n- Module 14: Monitoring and Controlling Project Work (Earned Value Management (EVM), Integrated Change Control, Validating Scope).\r\n- Module 15: Project Closing (Formal Closure, Final Report, Lessons Learned, Celebrating Success).\r\n- Module 16: Introduction to Agile Project Management (Agile Manifesto, Scrum, Kanban).\r\n- Module 17: Course Review, Next Steps, and Wrap-up (Q&A, Action Planning, Certificate Distribution).', 5, 6),
(66, 'Comprehensive Project Management Bootcamp', NULL, 'Covers the entire PMBOK® Guide framework, from initiation to closure, with practical exercises for each phase.', 7, 7),
(67, 'PMP® (Project Management Professional) Certificati', NULL, 'Intensive review of PMBOK® Guide content, exam-taking strategies, and practice questions.', 1, 7),
(68, 'PRINCE2® Foundation & Practitioner Certification W', NULL, 'Covers the PRINCE2 methodology, principles, themes, and processes, preparing for both exams.', 1, 7),
(69, 'Agile Project Management Deep Dive (Scrum, Kanban,', NULL, 'In-depth exploration of various Agile frameworks, roles, ceremonies, and practical application.', 1, 7),
(70, 'Certified ScrumMaster® (CSM®) or Professional Scru', NULL, 'Focuses on Scrum theory, practices, and the Scrum Master role. Can be extended for more practice.', 7, 7),
(71, 'Agile Certified Practitioner (PMI-ACP)® Exam Prepa', NULL, 'Covers the breadth of Agile principles, practices, tools, and techniques for the PMI-ACP exam.', 1, 7),
(72, 'Mastering Project Scope, Schedule & Cost Control', NULL, 'Deep dive into advanced techniques for WBS, critical path, resource leveling, earned value management (EVM), and forecasting.', 1, 7),
(73, 'Advanced Risk Management for Projects & Programs', NULL, 'Qualitative and quantitative risk analysis, Monte Carlo simulation, risk response planning, and establishing a risk-aware culture.', 1, 7),
(74, 'Strategic Stakeholder Engagement & Communication E', NULL, 'Advanced techniques for stakeholder analysis, influence mapping, complex communication strategies, and managing difficult stakeholders.', 1, 7),
(75, 'Project Quality Management & Continuous Improvemen', NULL, 'Implementing quality planning, assurance, control, Six Sigma basics, and Lean principles for project quality.', 1, 7),
(76, 'Procurement, Contract & Vendor Management for Proj', NULL, 'In-depth look at procurement planning, solicitation, source selection, contract administration, and legal aspects.', 1, 7),
(77, 'Advanced Leadership & Influence for Project & Prog', NULL, 'Focus on transformational leadership, emotional intelligence, advanced negotiation, conflict resolution, and motivating high-performance teams.', 1, 7),
(78, 'Building & Leading High-Performing Project Teams', NULL, 'Team development models, conflict resolution, motivation strategies, remote team leadership, and fostering collaboration.', 1, 7),
(79, 'Change Management Leadership for Project Success', NULL, 'Understanding change impact, developing change management strategies (e.g., ADKAR), stakeholder buy-in, and overcoming resistance.', 1, 7),
(80, 'Facilitation & Workshop Design Skills for Project ', NULL, 'Techniques for designing and leading effective workshops, requirements gathering sessions, problem-solving meetings, and decision-making forums.', 1, 7),
(81, 'Program Management Essentials & PgMP® Preparation ', NULL, 'Focus on program lifecycle, benefits management, program governance, stakeholder engagement, and components of PgMP.', 1, 7),
(82, 'Portfolio Management: Strategy, Selection & Optimi', NULL, 'Aligning projects with strategic objectives, portfolio balancing, prioritization techniques, and resource capacity planning.', 1, 7),
(83, 'Establishing and Running a Project Management Offi', NULL, 'PMO types, functions, setup, governance, maturity models, and demonstrating PMO value.', 1, 7),
(84, 'Benefits Realization Management Workshop', NULL, 'Identifying, planning, tracking, and sustaining project and program benefits beyond delivery.', 1, 7),
(85, 'Managing IT & Software Development Projects (Agile', NULL, 'Specific challenges in IT, SDLC, Agile for software, DevOps considerations, and common IT project pitfalls.', 1, 7),
(86, 'Construction Project Management Principles & Pract', NULL, 'Focus on bidding, contracts, site management, safety, specific regulations, and scheduling in construction.', 1, 7),
(87, 'Advanced Microsoft Project for Enterprise Project ', NULL, 'Deep dive into resource pools, master projects, custom reporting, and integration with Project Server/Online.', 1, 7),
(88, 'Jira & Confluence Mastery for Agile Teams', NULL, 'Comprehensive training on configuring and using Jira for sprint management, backlog grooming, reporting, and Confluence for documentation.', 1, 7),
(89, 'Project Rescue & Turnaround Strategies', NULL, 'Identifying troubled projects, root cause analysis, developing recovery plans, and managing stakeholders during a crisis.', 1, 7),
(90, 'Business Analysis for Project Managers', NULL, 'Eliciting, analyzing, documenting, and managing requirements effectively, bridging the gap between business needs and project execution.', 1, 7),
(91, 'Data-Driven Project Management & Analytics', NULL, 'Using data for forecasting, performance measurement, decision-making, and identifying trends in project delivery.', 1, 7),
(92, 'Managing Complex & Mega Projects', NULL, 'Strategies for dealing with extreme complexity, multiple interdependent workstreams, large budgets, extended timelines, and diverse global stakeholders.', 1, 7),
(93, 'Organizational Project Management Maturity (OPM3) ', NULL, 'Assessing and improving an organization\'s project management capabilities.', 1, 7),
(94, 'Sustainable Project Management & Green Initiatives', NULL, 'Integrating sustainability principles (environmental, social, economic) into project lifecycles and decision-making.', 1, 7),
(95, 'Remote & Hybrid Project Team Management Mastery', NULL, 'Tools, techniques, communication strategies, and leadership skills for effectively managing distributed project teams.', 1, 7),
(96, 'Procurement Essentials Bootcamp', NULL, 'Core procurement principles, lifecycle, terminology, ethics, and role in the organization.', 1, 7),
(97, 'Strategic Sourcing & Category Management', NULL, 'Developing sourcing strategies, supplier market analysis, category planning, and TCO analysis.', 1, 7),
(98, 'Supplier Relationship Management (SRM) & Developme', NULL, 'Building collaborative supplier relationships, performance management, supplier development programs, and risk mitigation.', 1, 7),
(99, 'Negotiation Skills for Procurement Professionals', NULL, 'Preparation, tactics, principled negotiation, handling difficult negotiators, and achieving win-win outcomes in procurement.', 1, 7),
(100, 'Contract Law & Management in Procurement', NULL, 'Understanding contract fundamentals, key clauses, risk allocation, contract drafting essentials, and managing contract compliance.', 1, 7),
(101, 'Cost & Price Analysis in Procurement', NULL, 'Techniques for analyzing supplier pricing, cost breakdowns, value analysis, and should-cost modeling.', 1, 7),
(102, 'Public Sector Procurement & Tendering', NULL, 'Specific regulations, processes (RFP, RFQ, ITT), transparency, fairness, and compliance in government/public procurement.', 1, 7),
(103, 'Sustainable & Ethical Procurement Practices', NULL, 'Integrating environmental, social, and governance (ESG) criteria into procurement, supplier diversity, and ethical sourcing.', 1, 7),
(104, 'Procurement Risk Management', NULL, 'Identifying, assessing, and mitigating procurement risks (supplier failure, price volatility, geopolitical risks, etc.).', 1, 7),
(105, 'E-Procurement & Digital Transformation in Procurem', NULL, 'Utilizing e-sourcing, e-auctions, P2P systems, spend analytics, and emerging procurement technologies.', 1, 7),
(106, 'Logistics & Distribution Management Fundamentals', NULL, 'Core logistics concepts, warehousing, inventory, transportation modes, and distribution network design.', 1, 7),
(107, 'Warehouse Operations & Management Excellence', NULL, 'Layout design, materials handling, WMS systems, inventory control, order picking, safety, and performance metrics.', 1, 7),
(108, 'Transportation Management & Optimization', NULL, 'Mode selection, carrier management, freight negotiation, route planning, TMS systems, and reducing transport costs.', 1, 7),
(109, 'Inventory Management & Control Techniques', NULL, 'Demand forecasting, EOQ, safety stock, JIT, inventory valuation, ABC analysis, and minimizing holding costs.', 1, 7),
(110, 'International Logistics & Freight Forwarding', NULL, 'Incoterms®, customs procedures, import/export documentation, managing international freight, and working with freight forwarders.', 1, 7),
(111, 'Reverse Logistics & Returns Management', NULL, 'Managing product returns, disposition strategies (repair, refurbish, recycle, dispose), and minimizing reverse logistics costs.', 1, 7),
(112, 'Cold Chain Logistics Management', NULL, 'Specific requirements for temperature-sensitive goods, monitoring technologies, compliance, and risk management in cold chains.', 1, 7),
(113, 'Last-Mile Delivery & Urban Logistics', NULL, 'Challenges and strategies for efficient last-mile operations, crowd-sourcing, drone delivery, and urban consolidation centers.', 1, 7),
(114, 'Logistics Outsourcing & 3PL/4PL Management', NULL, 'Selecting and managing third-party logistics providers, service level agreements (SLAs), and performance monitoring.', 1, 7),
(115, 'Dangerous Goods Transportation & Handling', NULL, 'Regulations (IATA, IMDG, ADR), classification, packaging, labeling, documentation, and safety procedures.', 1, 7),
(116, 'Supply Chain Management (SCM) Strategy & Design', NULL, 'Developing SCM strategies aligned with business goals, network design, and value chain analysis.', 1, 7),
(117, 'Demand Planning & Forecasting in SCM', NULL, 'Statistical forecasting methods, collaborative forecasting (S&OP), demand shaping, and managing forecast accuracy.', 1, 7),
(118, 'Sales & Operations Planning (S&OP) / Integrated Bu', NULL, 'Aligning demand, supply, and financial plans across the organization.', 1, 7),
(119, 'Supply Chain Risk Management & Resilience', NULL, 'Identifying vulnerabilities, developing mitigation strategies, building resilient supply chains, and business continuity planning.', 1, 7),
(120, 'Lean Supply Chain Management & Waste Reduction', NULL, 'Applying Lean principles (Value Stream Mapping, Kaizen, 5S) to eliminate waste and improve flow in the supply chain.', 1, 7),
(121, 'Agile & Responsive Supply Chains', NULL, 'Designing supply chains for flexibility, speed, and adaptability to changing market demands.', 1, 7),
(122, 'Supply Chain Analytics & Performance Management', NULL, 'Key SCM metrics (OTIF, cash-to-cash cycle, inventory turns), data analysis, and using analytics for decision-making.', 1, 7),
(123, 'Global Supply Chain Management', NULL, 'Managing complexities of international sourcing, manufacturing, distribution, and navigating global trade dynamics.', 1, 7),
(124, 'Supply Chain Finance & Working Capital Management', NULL, 'Optimizing cash flow, inventory financing, trade finance, and managing financial risks in the supply chain.', 1, 7),
(125, 'Circular Economy & Sustainable Supply Chains', NULL, 'Designing closed-loop supply chains, product lifecycle management, and integrating sustainability into SCM.', 1, 7),
(126, 'Project Procurement & Subcontract Management', NULL, 'Managing procurement for large projects, subcontractor selection, performance management, and risk sharing.', 1, 7),
(127, 'Services Procurement & Managing Service Providers', NULL, 'Sourcing and managing professional services, IT services, and other indirect spend categories.', 1, 7),
(128, 'Advanced Contract Negotiation & Dispute Resolution', NULL, 'Complex negotiation strategies, handling deadlocks, mediation, arbitration, and managing contractual disputes.', 1, 7),
(129, 'Developing & Implementing Procurement Policies & P', NULL, 'Best practices for creating effective procurement governance frameworks.', 1, 7),
(130, 'Data Analytics & Business Intelligence for SCM Pro', NULL, 'Hands-on data analysis for SCM.', 1, 7),
(131, 'Blockchain Applications in Supply Chain Management', NULL, 'Understanding potential use cases (traceability, transparency, smart contracts) and implementation challenges.', 1, 7),
(132, 'AI & Machine Learning in Procurement & SCM', NULL, 'Exploring applications in demand forecasting, spend analysis, risk prediction, and process automation.', 1, 7),
(133, 'Humanitarian Logistics & Supply Chain Management', NULL, 'Specific challenges and best practices in disaster relief and development aid logistics.', 1, 7),
(134, 'Retail Supply Chain Management & Omni-Channel Logi', NULL, 'Managing inventory, distribution, and fulfillment for brick-and-mortar and e-commerce retail.', 1, 7),
(135, 'Manufacturing & Operations Planning in the Supply ', NULL, 'Production planning, scheduling, MRP/ERP systems, and shop floor control integration with SCM.', 1, 7),
(136, 'Leadership & Team Management in SCM Operations', NULL, 'Leading diverse teams, motivation, performance management, and change leadership in SCM.', 1, 7),
(137, 'Communication & Stakeholder Management in SCM', NULL, 'Effective communication with internal (sales, finance) and external (suppliers, customers, carriers) stakeholders.', 1, 7),
(138, 'Problem-Solving & Decision-Making in SCM', NULL, 'Analytical problem-solving, root cause analysis, and making data-driven decisions under pressure.', 1, 7),
(139, 'Change Management for SCM Transformation Projects', NULL, 'Leading and managing change initiatives related to new SCM systems, processes, or strategies.', 1, 7),
(140, 'Presentation & Reporting Skills for SCM Data & Ins', NULL, 'Effectively communicating SCM performance, analyses, and recommendations to management.', 1, 7),
(141, 'M&E Fundamentals Bootcamp', NULL, 'Core concepts, terminology (inputs, outputs, outcomes, impact), M&E purposes, types of M&E, and the M&E cycle. Introduction to results-based management.', 1, 7),
(142, 'Designing M&E Frameworks & Logic Models', NULL, 'Developing robust Theories of Change (ToC), Logical Framework Approaches (LogFrames), Results Frameworks, and Performance Monitoring Plans (PMPs).', 1, 7),
(143, 'Indicator Development & Management', NULL, 'Defining SMART indicators (quantitative and qualitative), developing indicator reference sheets (PIRS), setting baselines and targets, and managing indicator data.', 1, 7),
(144, 'Introduction to Evaluation Design & Methodologies', NULL, 'Overview of different evaluation types (formative, summative, process, impact), and introduction to major designs (experimental, quasi-experimental, non-experimental).', 1, 7),
(145, 'Data Collection Methods for M&E (Quantitative Focu', NULL, 'Designing surveys, sampling techniques, structured observation, quantitative data collection tools, and data quality assurance for quantitative data.', 1, 7),
(146, 'Data Collection Methods for M&E (Qualitative Focus', NULL, 'Conducting interviews (KIIs, IDIs), focus group discussions (FGDs), case studies, participatory methods, and qualitative data quality assurance.', 1, 7),
(147, 'Quantitative Data Analysis for M&E using SPSS/Stat', NULL, 'Basic descriptive and inferential statistics, data cleaning, analysis techniques relevant to M&E, and data visualization. (Software specific).', 1, 7),
(148, 'Qualitative Data Analysis for M&E', NULL, 'Thematic analysis, content analysis, coding techniques, using qualitative data analysis software (e.g., NVivo, ATLAS.ti - overview and basic use), and ensuring rigor.', 1, 7),
(149, 'Mixed-Methods Research & Analysis in M&E', NULL, 'Integrating quantitative and qualitative data, triangulation, sequencing methods, and drawing robust conclusions from mixed data.', 1, 7),
(150, 'M&E Data Visualization & Communication', NULL, 'Creating impactful charts, graphs, dashboards, and infographics. Tailoring M&E findings for different audiences and writing effective M&E reports.', 1, 7),
(151, 'Developing & Implementing M&E Information Systems ', NULL, 'Principles of MEIS design, selecting appropriate M&E software/platforms (e.g., DHIS2, KoboToolbox, custom solutions), data flow, and system management.', 1, 7),
(152, 'Impact Evaluation Design & Methods', NULL, 'Deep dive into experimental designs (RCTs), quasi-experimental designs (propensity score matching, difference-in-differences, regression discontinuity), and their application.', 1, 7),
(153, 'Participatory Monitoring & Evaluation (PM&E)', NULL, 'Principles and methods for involving stakeholders (beneficiaries, communities, staff) in M&E processes, fostering ownership and learning.', 1, 7),
(154, 'Gender-Responsive & Socially Inclusive M&E', NULL, 'Integrating gender analysis and social inclusion perspectives into M&E design, data collection, analysis, and reporting.', 1, 7),
(155, 'M&E for Complex Programs & Systems Thinking', NULL, 'Applying systems thinking to M&E, outcome harvesting, contribution analysis, and evaluating interventions in complex adaptive systems.', 1, 7),
(156, 'Cost-Effectiveness & Cost-Benefit Analysis in M&E', NULL, 'Methodologies for assessing the economic efficiency and value for money of programs and projects.', 1, 7),
(157, 'Managing M&E Projects & Teams', NULL, 'Planning M&E activities, budgeting for M&E, building M&E team capacity, managing consultants, and ensuring M&E quality.', 1, 7),
(158, 'Utilization-Focused Evaluation & Learning', NULL, 'Designing evaluations to maximize use by intended users, fostering learning cultures, and integrating M&E findings into decision-making (Adaptive Management).', 1, 7),
(159, 'M&E Ethics & Data Responsibility', NULL, 'Ethical considerations in M&E (informed consent, confidentiality, data privacy, Do No Harm), data security, and responsible data management.', 1, 7),
(160, 'Advanced Topics in M&E: Real-Time M&E, Big Data, a', NULL, 'Exploring emerging trends, use of mobile data collection, GIS in M&E, leveraging big data for M&E, and innovative M&E approaches.', 1, 7),
(163, 'Needs Assessment & Analysis in Crisis & Developmen', NULL, 'Rapid needs assessments (MIRA), participatory needs assessments, vulnerability and capacity analysis (VCA), and tools for data collection in diverse settings.', 1, 7),
(164, 'Project Design & Proposal Writing for Humanitarian', NULL, 'Logical Framework Approach (LogFrame), Theory of Change (ToC), developing project proposals for donors, SMART objectives, and results-based management.', 1, 7),
(165, 'Monitoring & Evaluation (M&E) for Humanitarian & D', NULL, 'M&E frameworks, indicator development, data collection methods, participatory M&E, accountability to affected populations (AAP), and learning from evaluations.', 1, 7),
(166, 'Food Security & Livelihoods Programming in Emergen', NULL, 'Assessing food insecurity, cash and voucher assistance, agricultural support, small enterprise development, and building resilient livelihoods.', 1, 7),
(167, 'Water, Sanitation & Hygiene (WASH) in Emergencies ', NULL, 'WASH needs assessment, hygiene promotion strategies, water supply options, sanitation technologies in diverse contexts, and menstrual hygiene management.', 1, 7),
(168, 'Shelter & Non-Food Items (NFIs) in Humanitarian Re', NULL, 'Shelter needs assessment, emergency shelter options, transitional shelter, NFI selection and distribution, and settlement planning basics.', 1, 7),
(169, 'Protection Mainstreaming & Child Protection in Cri', NULL, 'Principles of protection, identifying vulnerable groups, preventing and responding to gender-based violence (GBV), child protection in emergencies, and safe programming.', 1, 7),
(170, 'Health in Emergencies & Community Health Approache', NULL, 'Public health priorities in crises, disease surveillance, reproductive health in emergencies, mental health and psychosocial support (MHPSS), and community-based health interventions.', 1, 7),
(171, 'Education in Emergencies & Development', NULL, 'Ensuring access to quality education in crisis contexts, child-friendly spaces, psychosocial support through education, accelerated learning programs, and education system strengthening.', 1, 7),
(172, 'Disaster Risk Reduction (DRR) & Climate Change Ada', NULL, 'Understanding disaster risk, community-based DRR, early warning systems, climate change impacts on vulnerable communities, and integrating DRR and CCA into development planning.', 1, 7),
(173, 'Humanitarian Logistics & Supply Chain Management', NULL, 'Procurement in emergencies, warehousing, inventory management, transportation, distribution systems, and fleet management in challenging contexts.', 1, 7),
(174, 'Safety & Security Management for Field Staff in Hu', NULL, 'Risk assessment, security protocols, incident management, communication procedures, and personal security for aid workers.', 1, 7),
(175, 'Financial Management & Grant Compliance for NGOs', NULL, 'Budgeting for humanitarian/development projects, donor reporting, financial controls, compliance with grant requirements, and fraud prevention.', 1, 7),
(176, 'Community Engagement & Accountability (CEA/AAP)', NULL, 'Principles of accountability to affected populations, establishing feedback and complaints mechanisms, participatory approaches, and communicating with communities.', 1, 7),
(177, 'Leadership & Team Management in Humanitarian & Dev', NULL, 'Leading diverse teams in high-stress environments, cross-cultural communication, conflict resolution, and staff well-being.', 1, 7),
(178, 'Advocacy & Campaigning for Social Change', NULL, 'Developing advocacy strategies, identifying advocacy targets, crafting compelling messages, media engagement, and mobilizing support for social causes.', 1, 7),
(179, 'Gender Equality & Women\'s Empowerment in Developme', NULL, 'Gender analysis, mainstreaming gender in programs, addressing gender-based violence, and promoting women\'s leadership and economic empowerment.', 1, 7),
(180, 'Conflict Sensitivity & Peacebuilding Approaches', NULL, 'Understanding conflict dynamics (Do No Harm), conflict analysis tools, integrating conflict sensitivity into programming, and introduction to peacebuilding strategies.', 1, 7),
(181, 'GIS Fundamentals Bootcamp (using ArcGIS Pro or QGIS)', NULL, 'Core GIS concepts, spatial data models (vector, raster), map projections, coordinate systems, data acquisition, basic geoprocessing, and cartography. (Software specific)', 1, 7),
(182, 'Advanced ArcGIS Pro for Spatial Analysis & Geoprocessing', NULL, 'In-depth exploration of ArcGIS Pro tools, model builder, Python scripting (ArcPy basics), advanced vector and raster analysis techniques.', 1, 7),
(183, 'Advanced QGIS for Open Source GIS Mastery', NULL, 'Comprehensive QGIS usage, plugin ecosystem, advanced geoprocessing, PyQGIS scripting, and integration with other open-source tools (e.g., GRASS, SAGA).', 1, 7),
(184, 'Spatial Database Management with PostGIS & PostgreSQL', NULL, 'Designing, creating, and managing spatial databases, SQL for spatial queries, indexing, and integration with GIS software.', 1, 7),
(185, 'Web GIS & Online Mapping (using ArcGIS Online/Enterprise or Open Source Stacks)', NULL, 'Developing web maps and applications, sharing GIS data online, Esri\'s web platform, or open-source alternatives (Leaflet, OpenLayers, GeoServer).', 1, 7),
(186, 'Fundamentals of Remote Sensing & Image Interpretation', NULL, 'Physics of remote sensing, electromagnetic spectrum, sensor types (optical, radar, LiDAR), image characteristics, and visual image interpretation techniques.', 1, 7),
(187, 'Digital Image Processing for Remote Sensing (using ENVI, ERDAS Imagine, or SNAP)', NULL, 'Radiometric and geometric corrections, image enhancement, mosaicking, subsetting, and pre-processing workflows. (Software specific)', 1, 7),
(188, 'Image Classification & Feature Extraction Techniques', NULL, 'Supervised and unsupervised classification, object-based image analysis (OBIA), accuracy assessment, and extracting specific features from imagery.', 1, 7),
(189, 'Hyperspectral Remote Sensing & Analysis', NULL, 'Principles of hyperspectral imaging, data processing, spectral libraries, endmember analysis, and advanced classification techniques for hyperspectral data.', 1, 7),
(190, 'Radar Remote Sensing (SAR) & Applications', NULL, 'Principles of SAR, data acquisition (e.g., Sentinel-1), interferometry (InSAR/DInSAR basics), speckle filtering, and applications (DEM generation, change detection, deformation monitoring).', 1, 7),
(191, 'LiDAR Data Processing & Analysis', NULL, 'LiDAR principles, point cloud processing, DEM/DSM generation, feature extraction (buildings, vegetation), and 3D visualization.', 1, 7),
(192, 'GIS & Remote Sensing for Environmental Management & Conservation', NULL, 'Applications in habitat mapping, deforestation monitoring, species distribution modeling, water resource management, and climate change impact assessment.', 1, 7),
(193, 'GIS & Remote Sensing in Agriculture & Precision Farming', NULL, 'Crop monitoring, yield estimation, soil mapping, variable rate application, and optimizing agricultural practices using geospatial data.', 1, 7),
(194, 'Urban Planning & Smart Cities with GIS & Remote Sensing', NULL, 'Land use planning, transportation modeling, infrastructure management, urban growth monitoring, and smart city applications.', 1, 7),
(195, 'GIS & Remote Sensing for Disaster Management & Emergency Response', NULL, 'Hazard mapping (floods, landslides, wildfires), damage assessment, early warning systems, and situational awareness during emergencies.', 1, 7),
(196, 'Natural Resource Management using GIS & Remote Sensing', NULL, 'Forestry applications (inventory, health assessment), mining and geology, coastal zone management, and renewable energy siting.', 1, 7),
(197, 'Public Health & Epidemiology with GIS & Remote Sensing', NULL, 'Disease mapping, spatial epidemiology, access to healthcare analysis, and environmental health risk assessment.', 1, 7),
(198, 'Archaeology & Cultural Heritage Management with GIS & Remote Sensing', NULL, 'Site prospection, landscape archaeology, artifact mapping, and monitoring heritage sites.', 1, 7),
(199, 'Geospatial Statistics & Spatial Data Analysis', NULL, 'Spatial autocorrelation (Moran\'s I), interpolation techniques (Kriging, IDW), geographically weighted regression (GWR), and hotspot analysis.', 1, 7),
(200, 'Geospatial Programming with Python (Advanced)', NULL, 'In-depth Python scripting for GIS and remote sensing using libraries like GDAL/OGR, Rasterio, Shapely, Fiona, GeoPandas, and scikit-image.', 1, 7),
(201, 'Machine Learning & Deep Learning for Geospatial Data', NULL, 'Applying ML/DL algorithms (e.g., Random Forest, SVM, CNNs) for image classification, object detection, and predictive modeling with satellite/aerial imagery.', 1, 7),
(202, 'Big Geospatial Data Management & Cloud Computing', NULL, 'Working with large volumes of geospatial data, cloud platforms (AWS, Google Earth Engine, Microsoft Planetary Computer), and distributed processing.', 1, 7),
(203, 'UAV (Drone) Photogrammetry & Data Processing', NULL, 'Flight planning, data acquisition with UAVs, Structure from Motion (SfM) photogrammetry, generating orthomosaics, DSMs, and 3D models from drone imagery.', 1, 7),
(204, 'Mobile GIS & Field Data Collection', NULL, 'Using mobile GIS apps (e.g., ArcGIS Field Maps, QField, Input App) for field data capture, GPS integration, survey design, and data synchronization.', 1, 7),
(205, 'Geospatial Project Management & Communication', NULL, 'Planning and managing GIS/RS projects, quality assurance/quality control (QA/QC) for geospatial data, creating effective geospatial reports and presentations, and communicating results to diverse audiences.', 1, 7),
(206, 'IT Fundamentals & Computer Hardware Essentials', NULL, 'Core IT concepts, computer components, operating systems basics, networking fundamentals, troubleshooting common hardware/software issues.', 1, 7),
(207, 'Introduction to Programming with Python', NULL, 'Python syntax, data types, control flow, functions, basic data structures, and problem-solving using Python. (Suitable for beginners).', 1, 7),
(208, 'Web Development Basics: HTML, CSS & JavaScript Fundamentals', NULL, 'Creating static web pages with HTML, styling with CSS, and adding interactivity with basic JavaScript.', 1, 7),
(209, 'Introduction to Databases & SQL', NULL, 'Relational database concepts, writing basic SQL queries (SELECT, INSERT, UPDATE, DELETE), data types, and simple database design.', 1, 7),
(210, 'Linux Essentials & Command Line Interface (CLI)', NULL, 'Navigating the Linux file system, basic commands, shell scripting fundamentals, user management, and permissions.', 1, 7),
(211, 'Networking Fundamentals & TCP/IP', NULL, 'OSI model, TCP/IP suite, IP addressing (IPv4/IPv6), subnetting, basic routing and switching concepts, and common network protocols.', 1, 7),
(212, 'Cybersecurity Fundamentals & Threat Awareness', NULL, 'Common cyber threats (malware, phishing, ransomware), security best practices, password management, network security basics, and data protection principles.', 1, 7),
(213, 'Introduction to Ethical Hacking & Penetration Testing Concepts', NULL, 'Understanding attacker methodologies, vulnerability scanning basics, penetration testing phases (overview), and common security tools (conceptual).', 1, 7),
(214, 'Cloud Computing Fundamentals (AWS, Azure, or GCP focus)', NULL, 'Core cloud concepts (IaaS, PaaS, SaaS), benefits of cloud, introduction to key services (compute, storage, databases) of a major cloud provider. (Provider specific).', 1, 7),
(215, 'Introduction to Data Analytics & Visualization (using Excel or Power BI/Tableau)', NULL, 'Importing and cleaning data, basic data analysis techniques, creating charts and dashboards to communicate insights. (Tool specific).', 1, 7),
(216, 'Big Data Fundamentals & Concepts', NULL, 'Understanding big data characteristics (Volume, Velocity, Variety), Hadoop/Spark ecosystem overview, and common use cases for big data.', 1, 7),
(217, 'Introduction to Agile & Scrum for IT Projects', NULL, 'Agile principles, Scrum framework (roles, events, artifacts), and applying Agile methodologies to software development or IT projects.', 1, 7),
(218, 'Version Control with Git & GitHub/GitLab', NULL, 'Understanding version control, basic Git commands (commit, push, pull, branch, merge), and collaborating using platforms like GitHub or GitLab.', 1, 7),
(219, 'IT Service Management (ITSM) & ITIL Foundation Overview', NULL, 'Key ITSM concepts, ITIL framework principles, service lifecycle, and best practices for delivering IT services.', 1, 7),
(220, 'Introduction to DevOps & CI/CD Concepts', NULL, 'Understanding DevOps culture and practices, continuous integration/continuous delivery (CI/CD) pipelines (overview), and common DevOps tools (conceptual).', 1, 7),
(221, 'Sustainable Agriculture & Agroecology Bootcamp', NULL, 'Principles of sustainable farming, soil health management, water conservation, biodiversity, and integrated farming systems.', 1, 7),
(222, 'Integrated Pest Management (IPM) & Plant Health', NULL, 'Identifying common pests and diseases, biological control, cultural practices, safe pesticide use (when necessary), and plant health diagnostics.', 1, 7),
(223, 'Soil Health Management & Conservation Agriculture', NULL, 'Soil fertility, composting, cover cropping, no-till/minimum tillage, soil erosion control, and soil testing & interpretation.', 1, 7),
(224, 'Water-Efficient Irrigation & Management Techniques', NULL, 'Drip irrigation, sprinkler systems, rainwater harvesting, irrigation scheduling, and managing water resources sustainably in agriculture.', 1, 7),
(225, 'Organic Farming Principles & Certification Processes', NULL, 'Organic standards, transitioning to organic, natural inputs, pest and disease management in organic systems, and the certification process.', 1, 7),
(226, 'Climate-Smart Agriculture & Adaptation Strategies', NULL, 'Understanding climate change impacts on agriculture, developing resilient farming systems, drought/flood tolerant crops, and climate forecasting for farming.', 1, 7),
(227, 'Sustainable Livestock Management & Animal Welfare', NULL, 'Principles of ethical livestock rearing, rotational grazing, feed management, animal health and disease prevention, and humane handling.', 1, 7),
(228, 'Small Ruminant (Goats/Sheep) Production & Management', NULL, 'Breed selection, housing, nutrition, health care, reproduction, and value addition for small ruminants.', 1, 7),
(229, 'Poultry Production & Management (Small-Scale & Commercial)', NULL, 'Broiler and layer management, housing systems, biosecurity, feed formulation, disease control, and egg/meat processing basics.', 1, 7),
(230, 'Aquaculture & Fish Farming Systems', NULL, 'Pond construction and management, fish species selection, feed management, water quality, disease prevention, and harvesting techniques.', 1, 7),
(231, 'Agribusiness Management & Entrepreneurship', NULL, 'Developing business plans for agricultural enterprises, financial management, marketing, record keeping, and accessing finance for agribusiness.', 1, 7),
(232, 'Agricultural Value Chain Development & Analysis', NULL, 'Mapping value chains, identifying bottlenecks and opportunities, strengthening linkages, and improving efficiency from farm to market.', 1, 7),
(233, 'Post-Harvest Management & Value Addition for Agricultural Products', NULL, 'Reducing post-harvest losses, storage techniques, primary processing (drying, cleaning, grading), packaging, and simple value-added product development.', 1, 7),
(234, 'Agricultural Marketing & Access to Markets', NULL, 'Understanding market dynamics, identifying market opportunities, contract farming, collective marketing, and linking smallholders to formal markets.', 1, 7),
(235, 'Agricultural Cooperatives & Farmer Organization Management', NULL, 'Principles of cooperative development, governance, financial management, member services, and strengthening farmer groups.', 1, 7),
(236, 'Agricultural Policy Analysis & Advocacy for Development', NULL, 'Understanding key agricultural policies, policy impact assessment, and strategies for advocating pro-poor and sustainable agricultural policies.', 1, 7),
(237, 'Agricultural Extension & Advisory Services for Rural Development', NULL, 'Modern extension approaches, communication skills for extension workers, farmer field schools, use of ICT in extension, and participatory methods.', 1, 7),
(238, 'Digital Agriculture & Precision Farming Technologies', NULL, 'Introduction to GPS, GIS, remote sensing, drones, mobile apps, and data analytics for improving farm management and decision-making.', 1, 7),
(239, 'Seed Systems Development & Quality Seed Production', NULL, 'Principles of seed production, variety selection, quality control, seed storage, and developing sustainable local seed systems.', 1, 7),
(240, 'Gender Mainstreaming & Social Inclusion in Agricultural Development', NULL, 'Understanding gender roles in agriculture, addressing inequalities, empowering women farmers, and ensuring inclusive agricultural programs.', 1, 7),
(241, 'Accounting Fundamentals for Non-Accountants', NULL, 'Understanding basic accounting equation, debits/credits, financial statements (Balance Sheet, Income Statement, Cash Flow Statement), and key terminology.', 1, 7),
(242, 'Bookkeeping & Financial Record Keeping Essentials', NULL, 'Practical skills in recording transactions, managing ledgers, bank reconciliation, and preparing trial balances. (Could include basic accounting software intro).', 1, 7),
(243, 'Understanding & Analyzing Financial Statements', NULL, 'Deep dive into interpreting financial statements, ratio analysis (liquidity, profitability, solvency), and identifying financial health.', 1, 7),
(244, 'Generally Accepted Accounting Principles (GAAP) Overview', NULL, 'Key principles, standards, and concepts underpinning financial reporting in a specific jurisdiction (e.g., US GAAP or IFRS basics).', 1, 7),
(245, 'Internal Controls & Fraud Prevention for Accountants', NULL, 'Designing and implementing effective internal controls, identifying fraud risks, and understanding fraud detection techniques.', 1, 7),
(246, 'Accounts Payable & Receivable Management', NULL, 'Best practices for managing vendor payments, invoicing, credit control, and optimizing cash collection cycles.', 1, 7),
(247, 'Management Accounting for Decision Making', NULL, 'Using accounting information for internal planning, control, and decision-making; cost behavior, CVP analysis.', 1, 7);
INSERT INTO `course` (`course_id`, `course_name`, `pdf_filename`, `course_description`, `duration_id`, `fee_id`) VALUES
(248, 'Cost Accounting & Analysis Techniques', NULL, 'Job costing, process costing, activity-based costing (ABC), variance analysis, and product/service costing.', 1, 7),
(249, 'Budgeting, Planning & Forecasting for Managers', NULL, 'Developing operational and capital budgets, forecasting techniques, variance analysis, and performance reporting against budgets.', 1, 7),
(250, 'Performance Measurement & Management (using Financial & Non-Financial Metrics)', NULL, 'Developing KPIs, balanced scorecard concepts, and linking financial performance to strategic objectives.', 1, 7),
(251, 'Corporate Finance Fundamentals', NULL, 'Time value of money, risk and return, capital budgeting basics, cost of capital, and working capital management.', 1, 7),
(252, 'Capital Budgeting & Investment Appraisal Techniques', NULL, 'Evaluating investment projects using NPV, IRR, Payback Period, Profitability Index, and sensitivity analysis.', 1, 7),
(253, 'Working Capital Management Strategies', NULL, 'Optimizing cash, accounts receivable, accounts payable, and inventory to improve liquidity and profitability.', 1, 7),
(254, 'Financial Modeling & Valuation Basics (using Excel)', NULL, 'Building basic financial models, forecasting financial statements, and introduction to company valuation methods (DCF, Comparables).', 1, 7),
(255, 'Risk Management in Finance', NULL, 'Identifying, assessing, and managing financial risks (market risk, credit risk, liquidity risk, operational risk).', 1, 7),
(256, 'Sources of Finance & Capital Structure Decisions', NULL, 'Understanding debt and equity financing, IPOs, venture capital, and optimizing capital structure.', 1, 7),
(257, 'Advanced Financial Reporting & IFRS/GAAP Updates', NULL, 'Deeper dive into complex accounting standards (e.g., revenue recognition, leases, financial instruments) and recent updates. (Jurisdiction-specific).', 1, 7),
(258, 'Consolidated Financial Statements & Business Combinations', NULL, 'Accounting for subsidiaries, intercompany transactions, and mergers & acquisitions.', 1, 7),
(259, 'Taxation for Businesses – Fundamentals', NULL, 'Overview of corporate income tax, sales tax/VAT, payroll taxes, and tax planning basics. (Highly jurisdiction-specific).', 1, 7),
(260, 'Financial Statement Audit Process & Preparation', NULL, 'Understanding the audit process from the company\'s perspective, preparing for an audit, and interacting with auditors.', 1, 7),
(261, 'Forensic Accounting & Fraud Examination Techniques', NULL, 'Investigating financial irregularities, evidence gathering, and fraud detection methodologies.', 1, 7),
(262, 'Non-Profit Accounting & Financial Management', NULL, 'Unique accounting standards, fund accounting, grant management, and financial reporting for non-profit organizations.', 1, 7),
(263, 'Project Accounting & Financial Control for Projects', NULL, 'Tracking project costs, revenue recognition for projects, project budgeting, and variance analysis specific to projects.', 1, 7),
(264, 'International Financial Management & Foreign Exchange Risk', NULL, 'Managing finances for multinational companies, currency translation, and hedging FX exposure.', 1, 7),
(265, 'Treasury Management & Cash Flow Optimization', NULL, 'Advanced cash management techniques, short-term investments, banking relationships, and cash forecasting.', 1, 7),
(266, 'Accounting Information Systems (AIS) & ERP Fundamentals', NULL, 'Understanding AIS design, ERP systems (e.g., SAP, Oracle - overview), and their role in financial processes.', 1, 7),
(267, 'Data Analytics & Business Intelligence for Finance Professionals (using Excel/Power BI)', NULL, 'Using data analysis tools to extract insights from financial data, create dashboards, and improve decision-making.', 1, 7),
(268, 'FinTech & The Future of Finance', NULL, 'Overview of financial technology innovations (blockchain, AI, digital payments) and their impact on accounting and finance.', 1, 7),
(269, 'Cybersecurity for Finance & Accounting Professionals', NULL, 'Understanding cyber threats to financial data, data protection regulations, and best practices for securing financial systems.', 1, 7),
(270, 'Ethical Decision Making in Accounting & Finance', NULL, 'Exploring ethical dilemmas, professional codes of conduct (e.g., AICPA, IMA), and upholding integrity in financial roles.', 1, 7),
(271, 'Auditing Fundamentals Bootcamp', NULL, 'For new auditors or non-auditors. Covers the audit process (planning, fieldwork, reporting), key terminology, professional standards (ISA/GAAS), ethics, independence, and types of audits.', 1, 7),
(272, 'Internal Controls Masterclass (COSO Framework)', NULL, 'A deep dive into the COSO internal control framework, designing and assessing control activities, identifying control deficiencies, and testing the operating effectiveness of controls.', 1, 7),
(273, 'Risk-Based Audit Planning & Execution', NULL, 'Focuses on developing a risk-based audit plan, conducting risk assessments, linking risks to audit procedures, determining materiality, and allocating audit resources effectively.', 1, 7),
(274, 'Audit Evidence, Procedures & Working Paper Excellence', NULL, 'Advanced techniques for gathering sufficient and appropriate audit evidence, designing effective audit tests, and best practices for creating clear, concise, and review-ready audit documentation.', 1, 7),
(275, 'Effective Audit Reporting & Communication', NULL, 'Crafting impactful audit reports, writing clear findings and actionable recommendations, communicating results to management and the Audit Committee, and presentation skills for auditors.', 1, 7),
(276, 'Auditing Key Financial Cycles: A Practical Approach', NULL, 'A hands-on course covering the audit of major business cycles like revenue-to-cash, procure-to-pay, and inventory management, focusing on key controls and substantive testing.', 1, 7),
(277, 'Advanced Operational Auditing: Driving Efficiency & Effectiveness', NULL, 'Moves beyond compliance to focus on auditing business processes for efficiency, effectiveness, and economy (the \"3 Es\"), process mapping, identifying waste, and providing value-added recommendations.', 1, 7),
(278, 'Fraud Auditing & Forensic Investigation Techniques', NULL, 'Covers the fraud triangle, fraud risk assessment, designing fraud detection procedures, investigative techniques (including interviewing), evidence handling, and an introduction to forensic accounting.', 1, 7),
(279, 'Compliance Auditing: Frameworks & Methodologies', NULL, 'Focuses on designing and conducting compliance audits against laws, regulations (e.g., SOX, GDPR basics), internal policies, and contracts, including developing compliance testing programs.', 1, 7),
(280, 'Construction & Capital Project Auditing', NULL, 'A specialized course on auditing large construction and capital projects, focusing on contract compliance, cost verification, change order management, and project governance.', 1, 7),
(281, 'IT Audit Fundamentals: Auditing IT General Controls (ITGC)', NULL, 'A foundational course for IT auditors or financial auditors needing IT skills. Covers auditing logical access, change management, system operations, and backup/recovery controls.', 1, 7),
(282, 'Auditing Cybersecurity & Information Security Frameworks (NIST CSF, ISO 27001)', NULL, 'Focuses on assessing cybersecurity posture, auditing against established security frameworks, and evaluating controls related to threat detection, prevention, and response.', 1, 7),
(283, 'Cloud Computing Auditing: Risks & Control Strategies (AWS, Azure, GCP)', NULL, 'Covers the unique risks of cloud environments, auditing IaaS/PaaS/SaaS models, evaluating cloud provider controls (e.g., SOC reports), and assessing cloud security configurations.', 1, 7),
(284, 'Auditing IT Application Controls & SDLC', NULL, 'Focuses on auditing controls embedded within business applications (input, processing, output controls) and reviewing the controls throughout the Software Development Life Cycle (SDLC).', 1, 7),
(285, 'Data Analytics for Auditors: Practical Application', NULL, 'A hands-on course using tools like Excel (Power Query), ACL, IDEA, or Python to perform data analysis for audit, including fraud detection, outlier analysis, and full-population testing.', 1, 7),
(286, 'Leading & Managing the Internal Audit Function', NULL, 'For IA managers and aspiring leaders. Covers IIA Standards, developing the annual audit plan, managing the audit team, QAIP (Quality Assurance and Improvement Program), and effective interaction with the Audit Committee.', 1, 7),
(287, 'Enterprise Risk Management (ERM) for Internal Auditors', NULL, 'Focuses on the auditor\'s role in evaluating the effectiveness of the organization\'s ERM framework, auditing strategic risks, and integrating ERM with the internal audit plan.', 1, 7),
(288, 'Auditing Corporate Governance & Culture', NULL, 'Moves beyond processes to focus on assessing board effectiveness, ethical culture, tone at the top, and the alignment of governance structures with organizational objectives.', 1, 7),
(289, 'Agile Auditing: Principles & Implementation', NULL, 'An introduction to applying Agile principles to the internal audit process to increase flexibility, stakeholder engagement, and timeliness of assurance.', 1, 7),
(290, 'Continuous Auditing & Monitoring: A Practical Guide', NULL, 'Focuses on developing and implementing a continuous auditing and monitoring (CA/CM) program, leveraging technology to provide more timely assurance on key risks and controls.', 1, 7),
(291, 'Third-Party & Vendor Risk Management Auditing', NULL, 'Focuses on auditing the risks associated with third-party relationships, including contract compliance, performance management, data security, and reviewing SOC reports.', 1, 7),
(292, 'Environmental, Social & Governance (ESG) Auditing & Assurance', NULL, 'An emerging field focusing on how to provide assurance over ESG reporting, auditing sustainability practices, and evaluating controls related to ESG risks.', 1, 7),
(293, 'Supply Chain & Logistics Auditing', NULL, 'Covers the audit of supply chain processes, including procurement, inventory management, logistics, and warehousing, focusing on efficiency, cost control, and risk.', 1, 7),
(294, 'Auditing AI & Machine Learning Models', NULL, 'A forward-looking course on the unique risks of AI/ML systems, including data bias, model validation, explainability, and the controls needed for responsible AI.', 1, 7),
(295, 'Soft Skills & Stakeholder Management for Auditors', NULL, 'Focuses on the non-technical skills critical for audit success, including communication, negotiation, conflict resolution, influencing stakeholders, and building effective working relationships.', 1, 7),
(296, 'Data Management Fundamentals Bootcamp', NULL, 'Covers the complete data lifecycle, data types, quality principles, data governance basics, and the strategic role of data as an organizational asset.', 1, 7),
(297, 'Data Governance & Stewardship in Practice', NULL, 'A deep dive into establishing data governance frameworks, defining roles (Data Owners, Stewards, Custodians), creating data policies, and managing data ethics.', 1, 7),
(298, 'Data Quality Management: From Assessment to Improvement', NULL, 'Focuses on data profiling techniques, conducting data quality assessments, root cause analysis of quality issues, and implementing data cleansing and prevention strategies.', 1, 7),
(299, 'Master Data Management (MDM) Concepts & Implementation Strategy', NULL, 'Covers the principles of MDM, architectural styles (Registry, Centralized), developing a business case, data stewardship for master data, and planning an MDM initiative.', 1, 7),
(300, 'Database Design & SQL Fundamentals for Analysts', NULL, 'Teaches relational database design, normalization, ERDs, and core SQL skills for data definition (DDL), manipulation (DML), and complex querying (DQL).', 1, 7),
(301, 'Data Analysis & Statistical Thinking for Business Professionals', NULL, 'An introduction to descriptive and inferential statistics for non-statisticians, focusing on interpretation, hypothesis testing concepts, and avoiding common statistical fallacies, primarily using Excel.', 1, 7),
(302, 'Exploratory Data Analysis (EDA) with Python', NULL, 'A hands-on course using Pandas, Matplotlib, and Seaborn to thoroughly explore datasets, uncover patterns, identify anomalies, visualize distributions, and generate hypotheses.', 1, 7),
(303, 'Data Wrangling & Preparation for Analysis', NULL, 'Focuses on the critical pre-analysis steps of data cleaning, handling missing values, data transformation, feature engineering, and reshaping data using tools like Python (Pandas) or Power Query.', 1, 7),
(304, 'Applied Business Statistics with R or Python', NULL, 'Moves beyond fundamentals to cover practical application of t-tests, ANOVA, chi-square tests, and regression analysis for business problems, interpreting outputs correctly.', 1, 7),
(305, 'Quantitative Research Methods & Survey Data Analysis', NULL, 'Covers survey design, sampling techniques, questionnaire development, and the statistical analysis of survey data, including reliability testing and segmentation.', 1, 7),
(306, 'Effective Data Visualization & Dashboard Design', NULL, 'Focuses on the principles of visual perception, choosing the right chart types, storytelling with data, and designing clear, impactful, and actionable dashboards.', 1, 7),
(307, 'Business Intelligence (BI) Fundamentals & Architecture', NULL, 'Covers the BI ecosystem, data warehousing concepts (star schemas), ETL/ELT processes, and how BI tools connect to data sources to deliver reports and dashboards.', 1, 7),
(308, 'Power BI: From Data to Dashboard & Insights', NULL, 'A comprehensive workshop on using Power BI Desktop, including data connection and transformation with Power Query, data modeling, DAX for calculations, report building, and dashboard creation.', 1, 7),
(309, 'Tableau: From Data to Dashboard & Storytelling', NULL, 'A deep dive into using Tableau for data analysis and visualization, covering data connection and preparation (Tableau Prep), creating interactive visuals, Level of Detail (LOD) calculations, and building compelling stories.', 1, 7),
(310, 'Advanced Dashboarding & Data Storytelling Techniques', NULL, 'Moves beyond basic dashboards to focus on advanced interactivity, complex calculations, user-centered design, and crafting compelling data narratives that drive action and influence decisions.', 1, 7),
(311, 'Intensive Python for Data Analysis Bootcamp (Pandas & NumPy)', NULL, 'A 5-7 day deep dive focused exclusively on mastering data manipulation, cleaning, aggregation, and analysis using the powerful Pandas and NumPy libraries.', 1, 7),
(312, 'Intensive R for Data Analysis Bootcamp (Tidyverse Focus)', NULL, 'A comprehensive workshop on using the Tidyverse ecosystem in R, focusing on data manipulation with dplyr, visualization with ggplot2, and data wrangling with tidyr.', 1, 7),
(313, 'Advanced SQL for Data Analysis & Business Intelligence', NULL, 'For those who already know basic SQL, this course covers advanced querying techniques like window functions, Common Table Expressions (CTEs), complex joins, and performance optimization for analytical workloads.', 1, 7),
(314, 'Applied Predictive Analytics & Forecasting', NULL, 'Introduction to predictive modeling techniques, including linear and logistic regression, decision trees, and time series forecasting (e.g., ARIMA, Prophet) using Python or R.', 1, 7),
(315, 'Machine Learning Fundamentals for Analysts', NULL, 'A conceptual and applied introduction to machine learning, covering supervised vs. unsupervised learning, key algorithms (classification, regression, clustering), and model evaluation using libraries like scikit-learn.', 1, 7),
(316, 'Cloud Data Analytics Fundamentals (AWS, Azure, or GCP Focus)', NULL, 'Introduces cloud-based data services, including object storage, cloud data warehouses (e.g., Redshift, Synapse, BigQuery), and serverless query engines, on a chosen cloud platform.', 1, 7),
(317, 'Big Data Technologies & Concepts (Hadoop & Spark Overview)', NULL, 'An introduction to the big data ecosystem, covering concepts of HDFS, MapReduce, and a deeper look at Apache Spark for large-scale data processing.', 1, 7),
(318, 'Text Analytics & Natural Language Processing (NLP) Basics', NULL, 'Focuses on techniques for analyzing unstructured text data, including sentiment analysis, topic modeling, and text classification using Python libraries like NLTK or spaCy.', 1, 7),
(319, 'Data-Driven Marketing Analytics', NULL, 'A domain-specific course applying data analysis techniques to marketing challenges like customer segmentation, campaign analysis, A/B testing, and attribution modeling.', 1, 7),
(320, 'Data Strategy & Leadership for Managers', NULL, 'A non-technical course for leaders on how to build a data-driven culture, develop a data strategy aligned with business goals, measure the ROI of data initiatives, and effectively lead data teams.', 1, 7),
(321, 'Leadership Essentials: Building Influence & Credibility', NULL, 'For emerging leaders, this course focuses on understanding leadership styles, building trust, communicating a vision, and learning to influence peers and superiors without direct authority.', 1, 7),
(322, 'Communication & Interpersonal Skills for Leaders', NULL, 'A deep dive into active listening, assertive communication, non-verbal cues, giving and receiving feedback effectively, and building strong professional relationships.', 1, 7),
(323, 'Coaching Skills for Managers: Unlocking Team Potential', NULL, 'Teaches managers how to move from \"telling\" to \"asking,\" using coaching models like GROW to develop team members, empower problem-solving, and foster growth.', 1, 7),
(324, 'Performance Management Mastery: Driving Results & Development', NULL, 'Focuses on setting clear SMART goals, conducting meaningful performance appraisals, managing underperformance constructively, and linking performance to organizational objectives.', 1, 7),
(325, 'Building & Leading High-Performing Teams', NULL, 'Covers the stages of team development, fostering psychological safety, managing team dynamics, promoting shared accountability, and building a collaborative, results-oriented culture.', 1, 7),
(326, 'Conflict Resolution & Mediation for Managers', NULL, 'Equips leaders with the skills to identify sources of conflict, understand different conflict styles, mediate disputes between team members, and turn conflict into a constructive force.', 1, 7),
(327, 'Facilitation Skills for Productive Meetings & Workshops', NULL, 'Teaches leaders how to design and lead engaging meetings, facilitate brainstorming and decision-making sessions, manage group dynamics, and ensure clear outcomes.', 1, 7),
(328, 'Leading Remote & Hybrid Teams: Strategies for Success', NULL, 'Focuses on the unique challenges of distributed work, including communication protocols, building remote culture, virtual collaboration tools, performance management, and ensuring equity.', 1, 7),
(329, 'Leading Diverse & Inclusive Teams', NULL, 'Covers understanding unconscious bias, creating an inclusive environment where all voices are valued, leveraging diversity for innovation, and managing cross-cultural communication effectively.', 1, 7),
(330, 'Strategic Thinking & Execution for Leaders', NULL, 'Develops skills in seeing the bigger picture, analyzing competitive landscapes, translating organizational strategy into team-level action, and monitoring strategic progress.', 1, 7),
(331, 'Change Management Leadership: Guiding Teams Through Transition', NULL, 'Focuses on leading the \"people side\" of change, using models like Kotter\'s 8-Steps or ADKAR® to build buy-in, manage resistance, and successfully navigate organizational shifts.', 1, 7),
(332, 'Financial Acumen for Non-Financial Leaders', NULL, 'A practical course on understanding financial statements (P&L, Balance Sheet), budgeting, cost control, and using key financial metrics to make informed business decisions.', 1, 7),
(333, 'Innovation & Creative Leadership', NULL, 'Teaches leaders how to foster a culture of creativity, lead brainstorming sessions, apply design thinking principles to solve problems, and champion innovative ideas.', 1, 7),
(334, 'Customer-Centric Leadership: Building a Service Excellence Culture', NULL, 'Focuses on understanding customer needs, empowering teams to deliver exceptional service, and embedding a customer-first mindset throughout the organization.', 1, 7),
(335, 'Emotional Intelligence (EQ) for Advanced Leadership', NULL, 'A deep dive into self-awareness, self-regulation, empathy, and social skills, helping leaders manage their impact, build stronger relationships, and lead with greater influence.', 1, 7),
(336, 'Executive Presence & Impactful Communication', NULL, 'Focuses on developing gravitas, projecting confidence, commanding a room, presenting to senior leadership, and honing a powerful communication style.', 1, 7),
(337, 'Advanced Negotiation & Influencing Strategies', NULL, 'Covers complex negotiation tactics, multi-party negotiations, building strategic alliances, and mastering the art of persuasion and ethical influence in a corporate setting.', 1, 7),
(338, 'Resilience & Stress Management for Leaders', NULL, 'Provides tools for managing pressure, preventing burnout, building mental toughness, and leading with composure and clarity during challenging times.', 1, 7),
(339, 'Storytelling for Leaders: Inspiring Action & Connection', NULL, 'Teaches how to use narrative and storytelling techniques to communicate vision, explain complex ideas, build culture, and connect with stakeholders on an emotional level.', 1, 7),
(340, 'Crisis Leadership & Decision-Making Under Pressure', NULL, 'Focuses on frameworks for crisis management, effective communication during a crisis, leading teams through uncertainty, and post-crisis recovery and learning.', 1, 7),
(341, 'Project Leadership for Non-Project Managers', NULL, 'Equips functional managers and leaders with the skills to lead project-based work, including stakeholder management, scope definition, and driving project success.', 1, 7),
(342, 'Talent Management & Succession Planning', NULL, 'For managers involved in hiring and development, this course covers effective interviewing, identifying high-potentials, creating development plans, and retaining top talent.', 1, 7),
(343, 'Leading Digital Transformation', NULL, 'Focuses on understanding the impact of digital technologies, leading teams through digital change, fostering digital literacy, and driving innovation through technology.', 1, 7),
(344, 'Ethics & Values-Based Leadership', NULL, 'Explores frameworks for ethical decision-making, navigating moral dilemmas, and building and sustaining a culture of high integrity within a team and organization.', 1, 7),
(345, 'HR Fundamentals Bootcamp', NULL, 'For new HR professionals or managers. Covers the HR lifecycle, core functions (recruitment, compensation, performance management, employee relations), and key legal considerations.', 1, 7),
(346, 'Strategic Talent Acquisition & Recruitment Mastery', NULL, 'Advanced sourcing strategies (including digital), behavioral interviewing techniques, candidate experience design, employer branding, and recruitment analytics.', 1, 7),
(347, 'Onboarding & New Hire Orientation Excellence', NULL, 'Designing impactful onboarding programs that accelerate productivity, improve retention, and immerse new hires in the company culture.', 1, 7),
(348, 'Compensation & Benefits Design Fundamentals', NULL, 'Principles of compensation philosophy, job evaluation, salary structuring, designing competitive benefits packages, and an introduction to executive compensation.', 1, 7),
(349, 'HR Law & Compliance Essentials', NULL, 'A practical overview of key employment laws (e.g., related to hiring, discrimination, termination, wages), documentation, and risk mitigation. (Must be localized).', 1, 7),
(350, 'Employee Relations & Workplace Investigations', NULL, 'Managing employee grievances, conducting fair and thorough workplace investigations, documentation, and conflict resolution techniques.', 1, 7),
(351, 'Managing Difficult Conversations & Performance Issues', NULL, 'Equips HR and managers with frameworks for addressing underperformance, behavioral issues, and delivering difficult news with empathy and professionalism.', 1, 7),
(352, 'Labor Relations & Collective Bargaining Fundamentals', NULL, 'For unionized environments. Covers labor law basics, contract negotiation preparation, grievance handling, and maintaining a positive labor-management relationship.', 1, 7),
(353, 'Dispute Resolution & Mediation in the Workplace', NULL, 'Advanced skills in mediating conflicts between employees or between employees and management, focusing on finding common ground and sustainable solutions.', 1, 7),
(354, 'Creating a Positive Employee Relations Climate', NULL, 'Proactive strategies for fostering a positive work environment, improving communication, and building trust to minimize grievances and conflicts.', 1, 7),
(355, 'Performance Management: Modern Approaches & Systems', NULL, 'Designing effective performance management cycles, moving beyond annual appraisals, implementing continuous feedback, OKRs vs. KPIs, and linking performance to development.', 1, 7),
(356, 'Training & Development: Needs Analysis & Program Design', NULL, 'Conducting training needs analysis (TNA), designing effective learning programs based on adult learning principles, and developing training content.', 1, 7),
(357, 'Facilitation Skills for HR Professionals (\"Train the Trainer\")', NULL, 'Mastering facilitation techniques for leading training sessions, workshops, and meetings effectively.', 1, 7),
(358, 'Leadership Development Program Design & Implementation', NULL, 'Strategies for identifying high-potentials, designing leadership development programs, and creating a leadership pipeline.', 1, 7),
(359, 'Career Pathing & Succession Planning', NULL, 'Developing career frameworks for employees, identifying critical roles, and building a robust succession planning process to ensure business continuity.', 1, 7),
(360, 'Coaching & Mentoring for Employee Growth', NULL, 'Equips HR professionals and managers with coaching skills (e.g., GROW model) and shows how to establish effective mentoring programs within an organization.', 1, 7),
(361, 'Employee Engagement & Retention Strategies', NULL, 'Measuring employee engagement, analyzing survey results, and developing targeted interventions to improve morale, motivation, and retention.', 1, 7),
(362, 'Organizational Development (OD) Fundamentals', NULL, 'Introduction to OD concepts, systems thinking, diagnosis of organizational issues, and common OD interventions (e.g., team building, process improvement).', 1, 7),
(363, 'Change Management for HR Leaders', NULL, 'Leading the \"people side\" of organizational change, using frameworks like ADKAR® or Kotter\'s 8-Steps, managing resistance, and ensuring successful change adoption.', 1, 7),
(364, 'Organizational Design & Workforce Planning', NULL, 'Principles of effective organizational design, job design, skills gap analysis, and strategic workforce planning to align talent with future business needs.', 1, 7),
(365, 'Culture Development & Transformation', NULL, 'Understanding how to assess, define, and intentionally shape organizational culture to support strategic goals and employee well-being.', 1, 7),
(366, 'Designing & Conducting Employee Surveys (Engagement, Pulse, etc.)', NULL, 'Best practices in survey design, administration, analysis, and communicating results to drive action.', 1, 7),
(367, 'Team Building & Team Effectiveness Interventions', NULL, 'Advanced techniques for diagnosing team issues and facilitating interventions to improve collaboration, communication, and performance.', 1, 7),
(368, 'HR Analytics & Data-Driven Decision Making', NULL, 'Introduction to HR metrics and KPIs, using data to analyze turnover, recruitment effectiveness, etc., and presenting HR data stories to leadership.', 1, 7),
(369, 'HR Information Systems (HRIS) Selection & Implementation', NULL, 'Understanding the HR tech landscape, gathering requirements for an HRIS, managing the vendor selection process, and planning for a successful implementation.', 1, 7),
(370, 'Excel for HR Professionals: Advanced Data Analysis & Reporting', NULL, 'Mastering Excel skills for HR tasks, including PivotTables, VLOOKUP/XLOOKUP, conditional formatting, and creating HR dashboards.', 1, 7),
(371, 'Building HR Dashboards with Power BI or Tableau', NULL, 'A hands-on course on using a BI tool to connect to HR data and build interactive dashboards for workforce analytics.', 1, 7),
(372, 'Digital HR & The Future of Work', NULL, 'Exploring the impact of AI, automation, and digital tools on the HR function, and preparing for future workplace trends.', 1, 7),
(373, 'Diversity, Equity & Inclusion (DEI) Strategy & Implementation', NULL, 'Moving beyond awareness to develop and implement a comprehensive DEI strategy, including metrics, programs, and accountability.', 1, 7),
(374, 'Unconscious Bias & Inclusive Leadership Training', NULL, 'A deep dive into identifying unconscious biases and providing leaders with the skills to foster inclusive team environments.', 1, 7),
(375, 'Employee Well-being & Mental Health in the Workplace', NULL, 'Designing and implementing holistic well-being programs, supporting mental health, and training managers to recognize and respond to employee distress.', 1, 7),
(376, 'Creating an Accessible & Accommodating Workplace', NULL, 'Understanding disability inclusion, legal requirements for accommodations, and fostering a culture of accessibility.', 1, 7),
(377, 'Gender Equity & Women in Leadership Programs', NULL, 'Focuses on analyzing gender pay gaps, addressing barriers to advancement, and designing programs to support women\'s leadership development.', 1, 7),
(378, 'Employer Branding & Talent Marketing', NULL, 'Strategies for creating a compelling Employee Value Proposition (EVP) and using marketing techniques to attract top talent.', 1, 7),
(379, 'Global HR & Managing a Multinational Workforce', NULL, 'Understanding the complexities of international HR, including cross-cultural management, expatriate management, and global compliance basics.', 1, 7),
(380, 'Mergers & Acquisitions (M&A): The HR Role in Integration', NULL, 'Focuses on HR\'s critical role during M&A, including due diligence, culture integration, communication, and harmonizing policies and benefits.', 1, 7),
(381, 'HR Business Partner (HRBP) Masterclass', NULL, 'Develops the strategic, consulting, and business acumen skills needed for HR professionals to be effective strategic partners to business leaders.', 1, 7),
(382, 'Compensation Design: Advanced Topics & Executive Comp', NULL, 'For experienced professionals. Covers advanced salary structuring, incentive plan design (sales, bonus), equity compensation, and principles of executive compensation.', 1, 7),
(383, 'Organizational Network Analysis (ONA) for HR', NULL, 'An introduction to using ONA to understand collaboration patterns, identify key influencers, and improve organizational effectiveness.', 1, 7),
(384, 'HR Project Management', NULL, 'Applying project management principles to successfully lead and execute HR initiatives (e.g., new system implementation, policy rollout, program launch).', 1, 7),
(385, 'Remote & Hybrid Work Policy & Program Design', NULL, 'Focuses on creating the policies, communication protocols, and support systems needed for successful distributed work models.', 1, 7),
(386, 'HR for Startups & Small Businesses', NULL, 'A practical guide to setting up the essential HR functions from scratch in a high-growth, resource-constrained environment.', 1, 7),
(387, 'Workforce Analytics with R or Python', NULL, 'An introductory course for HR professionals with an analytical aptitude to start using programming for more advanced workforce analysis.', 1, 7),
(388, 'Employee Experience (EX) Design & Journey Mapping', NULL, 'Applying design thinking principles to map and improve the entire employee lifecycle, from candidate to alumni.', 1, 7),
(389, 'HR Risk Management & Compliance Audits', NULL, 'Identifying key HR-related risks, developing mitigation strategies, and conducting internal audits of HR processes and compliance.', 1, 7),
(390, 'Building a Learning & Development (L&D) Strategy', NULL, 'Focuses on aligning the L&D function with business strategy, building a learning culture, and measuring the impact of training investments.', 1, 7),
(391, 'Total Rewards Strategy & Communication', NULL, 'Developing a holistic \"Total Rewards\" philosophy (compensation, benefits, well-being, recognition, development) and communicating its value to employees.', 1, 7),
(392, 'HR Consulting Skills for Internal Professionals', NULL, 'Develops the skills needed to act as an internal consultant: diagnosing problems, managing client relationships, influencing stakeholders, and co-creating solutions.', 1, 7),
(393, 'Agile for HR: Applying Agile Principles to HR Functions', NULL, 'An introduction to using Agile and Scrum methodologies to manage HR projects and processes for greater speed and flexibility.', 1, 7),
(394, 'The Psychology of Work: Applying I-O Psychology in HR', NULL, 'An introduction to key concepts from Industrial-Organizational Psychology and how they apply to selection, motivation, leadership, and team effectiveness.', 1, 7),
(395, 'Developing an IT Strategy Aligned with Business Goals', NULL, 'A foundational course on translating business objectives into a coherent IT strategy, creating a strategic roadmap, and communicating its value to the organization.', 1, 7),
(396, 'Digital Transformation Strategy & Leadership', NULL, 'Moves beyond IT strategy to focus on leading business-wide digital transformation, understanding disruptive technologies, and fostering a culture of digital innovation.', 1, 7),
(397, 'IT Business Acumen: Understanding the Language of Business', NULL, 'Equips IT leaders with financial literacy (P&L, balance sheets, ROI, TCO), marketing principles, and operational knowledge to be credible business partners.', 1, 7),
(398, 'Crafting the IT Value Proposition & Communicating with the C-Suite', NULL, 'Focuses on articulating the business value of IT investments, creating compelling business cases, and presenting effectively to executive leadership and the board.', 1, 7),
(399, 'IT Portfolio Management: Aligning Investments with Strategy', NULL, 'Teaches how to manage the portfolio of IT projects and services, prioritizing investments based on strategic value, risk, and resource capacity.', 1, 7),
(400, 'Enterprise Architecture Fundamentals for Leaders', NULL, 'An introduction to EA frameworks (e.g., TOGAF), understanding the role of architecture in aligning business and IT, and making architecture-informed decisions.', 1, 7),
(401, 'Innovation & Emerging Technology Strategy', NULL, 'Focuses on scouting, evaluating, and creating strategies for adopting emerging technologies like AI, IoT, Blockchain, and Quantum Computing (conceptual) to drive competitive advantage.', 1, 7),
(402, 'IT Governance Fundamentals (COBIT® Framework)', NULL, 'An introduction to the principles and framework of COBIT for governing and managing enterprise IT, focusing on value creation and risk optimization.', 1, 7),
(403, 'IT Risk Management & Compliance Frameworks (NIST, ISO 27001)', NULL, 'A practical course on identifying, assessing, and mitigating IT risks, understanding common compliance requirements, and implementing risk management frameworks.', 1, 7),
(404, 'Cybersecurity Strategy & Governance for Leaders', NULL, 'A non-technical course for leaders on understanding the threat landscape, establishing a cybersecurity governance framework, managing cyber risk, and leading during a security crisis.', 1, 7),
(405, 'Data Governance & Information Management Strategy', NULL, 'Focuses on establishing a data governance framework, defining data ownership and stewardship, creating data quality programs, and managing data as a strategic asset.', 1, 7),
(406, 'Cloud Governance & Financial Management (FinOps)', NULL, 'Covers strategies for governing cloud usage, managing security and compliance in the cloud, and implementing FinOps principles to optimize cloud costs.', 1, 7),
(407, 'Vendor & Partner Management Strategy', NULL, 'Focuses on strategic sourcing, negotiating and managing IT contracts, building effective vendor relationships, and mitigating third-party risks.', 1, 7),
(408, 'ITIL® 4 Strategy: Direct, Plan & Improve', NULL, 'A deep dive into the ITIL strategic components, focusing on creating a \"learning and improving\" IT organization, and aligning service management with business goals. (Can align with DPI certification).', 1, 7),
(409, 'IT Compliance & Audit Management', NULL, 'Prepares leaders to manage interactions with internal and external auditors, understand audit processes, and respond to audit findings effectively.', 1, 7),
(410, 'IT Leadership Essentials: From Manager to Leader', NULL, 'For new and aspiring IT leaders, this course covers the transition to leadership, building influence, emotional intelligence, and developing a personal leadership style.', 1, 7),
(411, 'Leading & Motivating High-Performing Technical Teams', NULL, 'Focuses on the unique challenges of leading engineers, developers, and other technical staff, including fostering autonomy, mastery, and purpose.', 1, 7),
(412, 'Change Management Leadership for IT Initiatives', NULL, 'Equips IT leaders with the skills to lead the \"people side\" of technology implementations, using frameworks like ADKAR® to manage resistance and drive adoption.', 1, 7),
(413, 'Agile & DevOps Leadership for Modern IT', NULL, 'Focuses on leading Agile transformations, fostering a DevOps culture of collaboration and automation, and empowering self-organizing teams.', 1, 7),
(414, 'Communication & Stakeholder Management for IT Leaders', NULL, 'Advanced skills in communicating technical concepts to non-technical audiences, managing stakeholder expectations, and negotiating for resources.', 1, 7),
(415, 'Conflict Resolution & Negotiation for Technical Leaders', NULL, 'Provides frameworks for mediating technical disagreements, resolving resource conflicts, and negotiating effectively with vendors and business partners.', 1, 7),
(416, 'Talent Management & Workforce Development in IT', NULL, 'Strategies for attracting, developing, and retaining top technical talent, skills gap analysis, and building a future-ready IT workforce.', 1, 7),
(417, 'Leading Remote & Hybrid Technical Teams', NULL, 'Focuses on specific strategies for communication, collaboration, performance management, and culture-building in distributed IT teams.', 1, 7),
(418, 'IT Financial Management & Budgeting', NULL, 'A practical course on developing and managing IT budgets (operational and capital), chargeback/showback models, and demonstrating the financial value of IT.', 1, 7),
(419, 'IT Service Management (ITSM) Strategy & Governance', NULL, 'Moves beyond day-to-day operations to focus on designing an ITSM strategy, selecting appropriate frameworks (like ITIL), and governing service delivery to meet business needs.', 1, 7),
(420, 'Lean IT: Driving Efficiency & Continuous Improvement', NULL, 'Applies Lean principles to IT processes (e.g., development, operations, service desk) to eliminate waste, improve flow, and deliver value more efficiently.', 1, 7),
(421, 'IT Project & Program Rescue Leadership', NULL, 'Focuses on the leadership skills needed to diagnose, replan, and lead the turnaround of failing IT projects and programs.', 1, 7),
(422, 'Measuring & Communicating IT Performance (KPIs & Metrics)', NULL, 'Focuses on developing a balanced scorecard of IT metrics that demonstrate operational excellence and business value, and creating effective dashboards for leadership.', 1, 7),
(423, 'Product Management for IT Leaders', NULL, 'An introduction to product management principles, helping IT leaders shift from a project-based to a product-centric mindset for internal and external applications.', 1, 7),
(424, 'Data-Driven IT Leadership: Using Analytics for Decision Making', NULL, 'Teaches IT leaders how to use operational and business data to make informed decisions about resources, projects, and strategy.', 1, 7),
(425, 'Ethical Leadership in Technology & AI', NULL, 'Explores the ethical dilemmas posed by new technologies like AI and data analytics, and frameworks for making responsible decisions.', 1, 7),
(426, 'Digital Workplace Strategy & Employee Experience', NULL, 'Focuses on designing a technology strategy that enhances employee productivity, collaboration, and overall experience in a modern workplace.', 1, 7),
(427, 'IT Sourcing & Cloud Strategy', NULL, 'A strategic course on making build vs. buy decisions, developing a multi-cloud or hybrid cloud strategy, and managing the complexities of modern IT sourcing.', 1, 7),
(428, 'Leading IT in Mergers & Acquisitions (M&A)', NULL, 'Focuses on the IT leader\'s role during M&A, including due diligence, technology integration planning, and harmonizing systems and teams.', 1, 7),
(429, 'Developing a Personal Leadership Brand for CIOs & IT Executives', NULL, 'A capstone course for senior leaders on defining their leadership philosophy, honing their executive presence, and building their professional network and influence.', 1, 7),
(430, 'Corporate Governance Fundamentals: Principles & Practices', NULL, 'An introduction to the core principles of corporate governance (accountability, fairness, transparency, responsibility), board structures, and the roles of management and the board.', 1, 7),
(431, 'Professional Ethics & Integrity in the Workplace', NULL, 'A foundational course exploring ethical theories, developing a framework for ethical decision-making, and navigating common workplace dilemmas with integrity.', 1, 7),
(432, 'Understanding & Implementing a Code of Conduct', NULL, 'Focuses on designing, implementing, and embedding a meaningful code of conduct that guides employee behavior and organizational culture.', 1, 7),
(433, 'Business Law & Ethics for Managers', NULL, 'Provides non-legal professionals with an essential understanding of contract law, employment law, intellectual property, and the ethical implications of business decisions. (Must be localized).', 1, 7),
(434, 'Introduction to Risk Management, Compliance & Ethics (RCE)', NULL, 'Shows how these three functions are interconnected and provides a framework for integrating them into a cohesive organizational strategy.', 1, 7),
(435, 'High-Impact Board of Directors: Roles, Responsibilities & Effectiveness', NULL, 'A deep dive for current and aspiring board members on fiduciary duties, strategic oversight, CEO evaluation, and best practices for board effectiveness.', 1, 7),
(436, 'Audit Committee Essentials: Financial Oversight & Integrity', NULL, 'Focuses on the specific role of the audit committee in overseeing financial reporting, internal controls, risk management, and the internal/external audit functions.', 1, 7),
(437, 'Compensation Committee Best Practices: Aligning Pay with Performance & Ethics', NULL, 'Covers designing executive compensation plans, ensuring fairness and transparency, and linking pay to long-term strategic and ethical performance.', 1, 7),
(438, 'Board-Level Strategy & Risk Oversight', NULL, 'Teaches board members how to effectively engage with and challenge management on strategy, oversee enterprise risk management, and guide the organization\'s risk appetite.', 1, 7),
(439, 'Corporate Secretary & Governance Professional Masterclass', NULL, 'A specialized course on the role of the corporate secretary in facilitating board operations, ensuring compliance, managing minutes, and advising on governance matters.', 1, 7),
(440, 'Designing & Implementing an Effective Ethics & Compliance Program', NULL, 'A practical guide to building a comprehensive E&C program based on frameworks like the U.S. Sentencing Guidelines, including policies, training, and monitoring.', 1, 7),
(441, 'Anti-Bribery & Anti-Corruption (ABAC) Compliance (FCPA, UK Bribery Act)', NULL, 'A deep dive into global anti-corruption laws, identifying bribery risks, conducting due diligence on third parties, and managing ABAC programs.', 1, 7),
(442, 'Conducting Effective Internal Investigations', NULL, 'Teaches skills for planning and conducting fair, objective, and thorough internal investigations into allegations of misconduct, from whistleblower reports to fraud.', 1, 7),
(443, 'Whistleblower Program Management & Retaliation Prevention', NULL, 'Focuses on establishing and managing a trusted whistleblowing/speak-up program, protecting reporters from retaliation, and fostering a culture of psychological safety.', 1, 7),
(444, 'Trade Compliance & Sanctions Essentials', NULL, 'An introduction to the complexities of international trade laws, export controls, and economic sanctions, and how to build a compliance program to manage these risks.', 1, 7),
(445, 'Third-Party Risk Management: Ethics & Compliance Due Diligence', NULL, 'A practical course on assessing and mitigating the ethical and compliance risks posed by suppliers, agents, distributors, and other business partners.', 1, 7),
(446, 'Conflicts of Interest: Identification & Management', NULL, 'Focuses on developing policies and processes for identifying, disclosing, and managing actual, potential, and perceived conflicts of interest for employees and leaders.', 1, 7),
(447, 'Ethical Leadership: Setting the Tone from the Top', NULL, 'Explores the critical role of leaders in shaping an ethical culture, leading by example, and making values-based decisions under pressure.', 1, 7),
(448, 'Building a Culture of Integrity & Psychological Safety', NULL, 'Focuses on the behavioral science behind ethical culture and provides strategies for fostering trust, transparency, and a \"speak-up\" environment.', 1, 7),
(449, 'Change Management for Ethics & Compliance Initiatives', NULL, 'Teaches how to apply change management principles to successfully roll out new policies, training programs, and cultural initiatives related to ethics and integrity.', 1, 7),
(450, 'Decision-Making with Integrity: Navigating Ethical Dilemmas', NULL, 'A case-study-based course that provides frameworks for analyzing complex ethical dilemmas where values may conflict, and making defensible decisions.', 1, 7),
(451, 'Measuring & Auditing Ethical Culture', NULL, 'An advanced course on how to use surveys, focus groups, and other tools to assess the health of an organization\'s ethical culture and report findings to leadership.', 1, 7),
(452, 'Public Sector Governance & Ethics', NULL, 'Focuses on the unique governance challenges in government and public agencies, including transparency, accountability, public trust, and specific codes of conduct for civil servants.', 1, 7),
(453, 'NGO & Non-Profit Governance', NULL, 'Covers the specific governance needs of non-profit organizations, including board responsibilities, fundraising ethics, program accountability, and managing stakeholder trust.', 1, 7),
(454, 'Data Governance, Privacy & Ethics', NULL, 'A deep dive into establishing governance for data assets, complying with privacy regulations (like GDPR), and navigating the ethical use of data, AI, and analytics.', 1, 7),
(455, 'Environmental, Social & Governance (ESG) Strategy & Reporting', NULL, 'Focuses on integrating ESG factors into corporate strategy, overseeing ESG performance, and understanding the evolving landscape of ESG reporting and assurance.', 1, 7),
(456, 'Family Business Governance: Balancing Family & Business', NULL, 'Explores best practices for governing family-owned enterprises, including establishing family councils, succession planning, and managing conflicts between family and business interests.', 1, 7),
(457, 'IT Governance (COBIT Framework) for Business Leaders', NULL, 'A non-technical overview of COBIT for business leaders, helping them understand how to ensure IT aligns with business goals and manages IT-related risks effectively.', 1, 7),
(458, 'Behavioral Ethics: Understanding Why Good People Do Bad Things', NULL, 'Explores the psychology and behavioral science behind unethical decisions, covering cognitive biases and situational pressures that can lead to misconduct.', 1, 7),
(459, 'Crisis Management & Ethical Communication', NULL, 'Focuses on leading with integrity during a crisis, managing communications transparently, and rebuilding trust after an ethical failure.', 1, 7),
(460, 'Digital Ethics & Responsible AI Governance', NULL, 'An advanced course on the ethical challenges of AI and automation, and frameworks for developing and implementing responsible AI governance.', 1, 7),
(461, 'Corporate Social Responsibility (CSR) & Shared Value Strategy', NULL, 'Moves beyond compliance to focus on how to create CSR strategies that are integrated with the core business and create \"shared value\" for society and the company.', 1, 7),
(462, 'Political Lobbying & Corporate Affairs: An Ethical Approach', NULL, 'Provides a framework for engaging in public policy advocacy and lobbying activities in an ethical and transparent manner.', 1, 7),
(463, 'Sustainable & Ethical Supply Chain Governance', NULL, 'Focuses on ensuring ethical labor practices, environmental stewardship, and anti-corruption measures throughout the global supply chain.', 1, 7),
(464, 'The Role of Internal Audit in Governance & Ethics', NULL, 'For auditors and leaders. Explores how the internal audit function can provide assurance and advisory services on governance effectiveness, risk management, and ethical culture.', 1, 7),
(465, 'Compliance Management Fundamentals (ISO 37301)', NULL, 'An introduction to designing, implementing, and managing an effective compliance management system based on international standards, covering the plan-do-check-act cycle.', 1, 7);
INSERT INTO `course` (`course_id`, `course_name`, `pdf_filename`, `course_description`, `duration_id`, `fee_id`) VALUES
(466, 'Corporate Law & Governance Essentials for Professionals', NULL, 'For non-lawyers. Covers fundamentals of corporate structures, directors\' duties, shareholder rights, and the legal basis of corporate governance.', 1, 7),
(467, 'Contract Law: Drafting, Negotiation & Management', NULL, 'A practical course on the entire contract lifecycle, from drafting key clauses and negotiation strategies to managing obligations and handling breaches.', 1, 7),
(468, 'Regulatory Affairs Fundamentals: The Role & Process', NULL, 'An overview of the regulatory affairs function, understanding the lifecycle of regulated products, and how to interact effectively with regulatory agencies.', 1, 7),
(469, 'Legal Research & Writing for Compliance Professionals', NULL, 'Teaches non-lawyers how to find and interpret laws and regulations, and how to write clear, concise, and defensible compliance policies and reports.', 1, 7),
(470, 'Understanding & Implementing a \"Speak-Up\" Culture & Whistleblower Programs', NULL, 'Focuses on creating trusted reporting channels, managing whistleblower reports, and building a culture that prevents retaliation and encourages reporting.', 1, 7),
(471, 'Conducting Effective Internal Investigations', NULL, 'A step-by-step guide to planning and conducting internal investigations into compliance and ethics allegations, including evidence gathering, interviewing, and reporting.', 1, 7),
(472, 'Anti-Bribery & Anti-Corruption (ABAC) Compliance Masterclass (FCPA, UK Bribery Act)', NULL, 'A deep dive into global anti-corruption laws, conducting risk assessments, third-party due diligence, and managing an ABAC program.', 1, 7),
(473, 'Anti-Money Laundering (AML) & Counter-Terrorist Financing (CTF) Fundamentals', NULL, 'For financial institutions and related businesses. Covers AML/CTF regulations, KYC/CDD procedures, transaction monitoring, and SAR/STR filing.', 1, 7),
(474, 'Economic Sanctions & Trade Controls Compliance', NULL, 'Focuses on navigating complex international sanctions regimes (e.g., OFAC, UN, EU), screening, and implementing a robust trade compliance program.', 1, 7),
(475, 'Fraud Risk Management & Prevention', NULL, 'Covers assessing fraud risks, designing and implementing anti-fraud controls, and utilizing data analytics for fraud detection.', 1, 7),
(476, 'Third-Party Risk Management for Legal & Compliance', NULL, 'A specialized course on managing the full lifecycle of third-party risk, from due diligence and onboarding to contract management and offboarding.', 1, 7),
(477, 'Data Privacy & Protection Fundamentals (GDPR Focus)', NULL, 'A comprehensive introduction to the principles of data privacy, focusing on the EU\'s GDPR as a global standard, including data subject rights, consent, and data transfer rules.', 1, 7),
(478, 'Implementing a Data Privacy Management Program', NULL, 'A practical course on building a privacy program, conducting Data Protection Impact Assessments (DPIAs), managing data breaches, and creating a privacy-by-design culture.', 1, 7),
(479, 'Cybersecurity Law & Regulation for Business', NULL, 'For leaders and compliance professionals. Covers the legal landscape of cybersecurity, data breach notification laws, and regulatory expectations for information security.', 1, 7),
(480, 'AI Governance, Ethics & Regulatory Compliance', NULL, 'An emerging field focusing on establishing governance frameworks for Artificial Intelligence, managing AI-related risks (bias, explainability), and navigating upcoming AI regulations.', 1, 7),
(481, 'E-Discovery & Digital Evidence Management', NULL, 'For legal and compliance teams. Covers the legal process of identifying, collecting, preserving, and producing electronic information for litigation or investigations.', 1, 7),
(482, 'Pharmaceutical & Medical Device Regulatory Affairs', NULL, 'A deep dive into the regulatory lifecycle of healthcare products, including clinical trials, marketing authorization (e.g., FDA, EMA processes), and post-market surveillance.', 1, 7),
(483, 'Financial Services Regulation & Compliance', NULL, 'Covers the key regulatory frameworks for banks, investment firms, and insurance companies, including capital requirements, conduct rules, and consumer protection.', 1, 7),
(484, 'Energy & Environmental Regulatory Compliance', NULL, 'Focuses on navigating environmental laws (e.g., related to emissions, waste, water), health and safety regulations (EHS), and specific regulations for the energy sector.', 1, 7),
(485, 'Food & Beverage Law & Regulatory Compliance', NULL, 'Covers food safety regulations (e.g., HACCP, FSMA), labeling requirements, advertising rules, and product recall procedures.', 1, 7),
(486, 'Telecommunications & Media Regulation', NULL, 'An overview of the regulatory frameworks governing telecommunications services, broadcasting, content, and media competition.', 1, 7),
(487, 'Advertising & Marketing Law & Compliance', NULL, 'Focuses on rules governing advertising claims, consumer protection, contests and sweepstakes, and digital marketing (e.g., email, social media).', 1, 7),
(488, 'Leading & Managing the Modern Compliance Function', NULL, 'For compliance leaders. Covers structuring the compliance team, budgeting, demonstrating ROI, and acting as a strategic advisor to the business.', 1, 7),
(489, 'Regulatory Agency Interaction & Inspection Management', NULL, 'Teaches best practices for communicating with regulators, preparing for regulatory inspections, and managing responses to inquiries and enforcement actions.', 1, 7),
(490, 'Crisis Management for Legal & Compliance Teams', NULL, 'Focuses on the role of legal and compliance in preparing for and responding to a corporate crisis, including communication, investigation, and remediation.', 1, 7),
(491, 'Negotiating & Managing Regulatory Settlements', NULL, 'For senior professionals. Covers strategies for negotiating with government agencies and managing the implementation of consent decrees or settlement agreements.', 1, 7),
(492, 'Compliance Monitoring & Testing: A Practical Guide', NULL, 'Focuses on developing a risk-based monitoring and testing plan to assess the effectiveness of compliance controls and report findings to management.', 1, 7),
(493, 'Legislative & Regulatory Monitoring & Advocacy', NULL, 'Teaches how to track upcoming changes in laws and regulations, analyze their potential impact, and effectively advocate for the organization\'s interests in the policy-making process.', 1, 7),
(494, 'Cross-Border Legal & Compliance Management', NULL, 'For multinational organizations. Covers the challenges of managing compliance across different legal jurisdictions and cultures.', 1, 7),
(495, 'Competition & Antitrust Law for Business', NULL, 'An introduction to the principles of antitrust law, focusing on identifying and avoiding risky practices like price-fixing, bid-rigging, and abuse of market power.', 1, 7),
(496, 'Intellectual Property (IP) Strategy & Management', NULL, 'For business leaders. Covers the basics of patents, trademarks, copyrights, and trade secrets, and how to build a strategy to protect and leverage IP assets.', 1, 7),
(497, 'Environmental, Social & Governance (ESG) Compliance & Reporting', NULL, 'Focuses on the evolving regulatory landscape for ESG disclosures, greenwashing risks, and building a compliant ESG reporting framework.', 1, 7),
(498, 'Product Compliance & Safety Management', NULL, 'Covers the lifecycle of product compliance, from design and testing to certification, labeling, and post-market surveillance.', 1, 7),
(499, 'Building a Culture of Compliance & Integrity', NULL, 'Moves beyond rules and policies to focus on the behavioral science and leadership actions needed to embed compliance and ethical behavior into the organizational DNA.', 1, 7);

-- --------------------------------------------------------

--
-- Table structure for table `duration`
--

CREATE TABLE `duration` (
  `duration_id` int(11) NOT NULL,
  `duration_days` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `duration`
--

INSERT INTO `duration` (`duration_id`, `duration_days`) VALUES
(1, '5'),
(2, '4'),
(3, '3'),
(5, '5'),
(6, '10'),
(7, '2'),
(8, '2'),
(9, '5'),
(10, '5'),
(11, '2'),
(12, '2'),
(13, '5'),
(14, '5'),
(15, '5'),
(16, '5'),
(17, '5'),
(18, '5'),
(19, '5'),
(20, '5'),
(21, '5'),
(22, '5'),
(23, '5'),
(24, '5'),
(25, '5'),
(26, '5'),
(27, '5'),
(28, '5'),
(29, '5');

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `fee_id` int(11) NOT NULL,
  `fee_amount_usd` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fees`
--

INSERT INTO `fees` (`fee_id`, `fee_amount_usd`) VALUES
(1, 1000.00),
(2, 1100.50),
(3, 1200.00),
(4, 1500.00),
(5, 2000.00),
(6, 3000.00),
(7, 2500.00),
(8, 2500.00),
(9, 2500.00),
(10, 2500.00),
(11, 2500.00),
(12, 2500.00),
(13, 2500.00),
(14, 2500.00),
(15, 2500.00),
(16, 2500.00),
(17, 2500.00),
(18, 2500.00),
(19, 2500.00),
(20, 2500.00),
(21, 2500.00),
(22, 2500.00);

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `registration_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `student_email` varchar(255) NOT NULL,
  `registration_type` enum('Online','Onsite') NOT NULL,
  `training_center` varchar(100) NOT NULL,
  `country` varchar(100) NOT NULL,
  `telephone` varchar(50) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `organisation_name` varchar(255) DEFAULT NULL,
  `num_individuals` int(11) NOT NULL DEFAULT 1,
  `total_fees_usd` decimal(10,2) NOT NULL,
  `invoicing_email` varchar(255) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`registration_id`, `course_id`, `student_name`, `student_email`, `registration_type`, `training_center`, `country`, `telephone`, `gender`, `organisation_name`, `num_individuals`, `total_fees_usd`, `invoicing_email`, `registration_date`) VALUES
(1, 1, 'Edwin Mutua', 'JAMENYA1988@GMAIL.COM', 'Online', '', '', '', '', NULL, 1, 0.00, '', '2025-06-30 18:49:15'),
(2, 1, 'EDWIN JAMENYA', 'JAMENYA1988@GMAIL.COM', 'Onsite', 'Dubai', 'Kenya', '+254794432341', 'Male', 'ENB', 6, 2999.94, 'tyropjamenya@gmail.com', '2025-06-30 19:38:43'),
(3, 1, 'EDWIN JAMENYA', 'JAMENYA1988@GMAIL.COM', 'Onsite', 'Kenya', 'Kenya', '+254794432341', 'Male', 'ENB', 5, 2499.95, 'gabriel.mugi66@gmail.com', '2025-06-30 19:44:15'),
(4, 1, 'EDWIN JAMENYA', 'JAMENYA1988@GMAIL.COM', 'Onsite', 'Kenya', 'Kenya', '0794432341', 'Prefer not to say', 'ENB', 5, 2499.95, 'JAMENYA1988@GMAIL.COM', '2025-06-30 22:48:05'),
(5, 1, 'EDWIN JAMENYA', 'JAMENYA1988@GMAIL.COM', 'Online', 'Rwanda', 'Kenya', '0794432341', 'Female', 'ENB', 5, 6000.00, 'JAMENYA1988@GMAIL.COM', '2025-07-01 01:49:25');

-- --------------------------------------------------------

--
-- Table structure for table `registration_type`
--

CREATE TABLE `registration_type` (
  `registration_type_id` int(11) NOT NULL,
  `type_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration_type`
--

INSERT INTO `registration_type` (`registration_type_id`, `type_name`) VALUES
(1, 'Online registration'),
(2, 'Onsite registration');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`course_id`),
  ADD KEY `fk_course_duration` (`duration_id`),
  ADD KEY `fk_course_fees` (`fee_id`);

--
-- Indexes for table `duration`
--
ALTER TABLE `duration`
  ADD PRIMARY KEY (`duration_id`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`fee_id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`registration_id`),
  ADD KEY `fk_registration_course` (`course_id`);

--
-- Indexes for table `registration_type`
--
ALTER TABLE `registration_type`
  ADD PRIMARY KEY (`registration_type_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=500;

--
-- AUTO_INCREMENT for table `duration`
--
ALTER TABLE `duration`
  MODIFY `duration_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `fee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `registration_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `registration_type`
--
ALTER TABLE `registration_type`
  MODIFY `registration_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `course`
--
ALTER TABLE `course`
  ADD CONSTRAINT `fk_course_duration` FOREIGN KEY (`duration_id`) REFERENCES `duration` (`duration_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_course_fees` FOREIGN KEY (`fee_id`) REFERENCES `fees` (`fee_id`) ON UPDATE CASCADE;

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `fk_registration_course` FOREIGN KEY (`course_id`) REFERENCES `course` (`course_id`);
--
-- Database: `icsnew`
--
CREATE DATABASE IF NOT EXISTS `icsnew` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `icsnew`;
--
-- Database: `phpmyadmin`
--
CREATE DATABASE IF NOT EXISTS `phpmyadmin` DEFAULT CHARACTER SET utf8 COLLATE utf8_bin;
USE `phpmyadmin`;

-- --------------------------------------------------------

--
-- Table structure for table `pma__bookmark`
--

CREATE TABLE `pma__bookmark` (
  `id` int(10) UNSIGNED NOT NULL,
  `dbase` varchar(255) NOT NULL DEFAULT '',
  `user` varchar(255) NOT NULL DEFAULT '',
  `label` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `query` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Bookmarks';

-- --------------------------------------------------------

--
-- Table structure for table `pma__central_columns`
--

CREATE TABLE `pma__central_columns` (
  `db_name` varchar(64) NOT NULL,
  `col_name` varchar(64) NOT NULL,
  `col_type` varchar(64) NOT NULL,
  `col_length` text DEFAULT NULL,
  `col_collation` varchar(64) NOT NULL,
  `col_isNull` tinyint(1) NOT NULL,
  `col_extra` varchar(255) DEFAULT '',
  `col_default` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Central list of columns';

-- --------------------------------------------------------

--
-- Table structure for table `pma__column_info`
--

CREATE TABLE `pma__column_info` (
  `id` int(5) UNSIGNED NOT NULL,
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `column_name` varchar(64) NOT NULL DEFAULT '',
  `comment` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `mimetype` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `transformation` varchar(255) NOT NULL DEFAULT '',
  `transformation_options` varchar(255) NOT NULL DEFAULT '',
  `input_transformation` varchar(255) NOT NULL DEFAULT '',
  `input_transformation_options` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Column information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__designer_settings`
--

CREATE TABLE `pma__designer_settings` (
  `username` varchar(64) NOT NULL,
  `settings_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Settings related to Designer';

-- --------------------------------------------------------

--
-- Table structure for table `pma__export_templates`
--

CREATE TABLE `pma__export_templates` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL,
  `export_type` varchar(10) NOT NULL,
  `template_name` varchar(64) NOT NULL,
  `template_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved export templates';

-- --------------------------------------------------------

--
-- Table structure for table `pma__favorite`
--

CREATE TABLE `pma__favorite` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Favorite tables';

-- --------------------------------------------------------

--
-- Table structure for table `pma__history`
--

CREATE TABLE `pma__history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db` varchar(64) NOT NULL DEFAULT '',
  `table` varchar(64) NOT NULL DEFAULT '',
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp(),
  `sqlquery` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='SQL history for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__navigationhiding`
--

CREATE TABLE `pma__navigationhiding` (
  `username` varchar(64) NOT NULL,
  `item_name` varchar(64) NOT NULL,
  `item_type` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Hidden items of navigation tree';

-- --------------------------------------------------------

--
-- Table structure for table `pma__pdf_pages`
--

CREATE TABLE `pma__pdf_pages` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `page_nr` int(10) UNSIGNED NOT NULL,
  `page_descr` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='PDF relation pages for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__recent`
--

CREATE TABLE `pma__recent` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Recently accessed tables';

--
-- Dumping data for table `pma__recent`
--

INSERT INTO `pma__recent` (`username`, `tables`) VALUES
('root', '[{\"db\":\"adept_programs\",\"table\":\"registrations\"},{\"db\":\"adept_programs\",\"table\":\"course\"},{\"db\":\"adept_programs\",\"table\":\"duration\"},{\"db\":\"adept_programs\",\"table\":\"fees\"}]');

-- --------------------------------------------------------

--
-- Table structure for table `pma__relation`
--

CREATE TABLE `pma__relation` (
  `master_db` varchar(64) NOT NULL DEFAULT '',
  `master_table` varchar(64) NOT NULL DEFAULT '',
  `master_field` varchar(64) NOT NULL DEFAULT '',
  `foreign_db` varchar(64) NOT NULL DEFAULT '',
  `foreign_table` varchar(64) NOT NULL DEFAULT '',
  `foreign_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Relation table';

-- --------------------------------------------------------

--
-- Table structure for table `pma__savedsearches`
--

CREATE TABLE `pma__savedsearches` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `search_name` varchar(64) NOT NULL DEFAULT '',
  `search_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved searches';

-- --------------------------------------------------------

--
-- Table structure for table `pma__table_coords`
--

CREATE TABLE `pma__table_coords` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `pdf_page_number` int(11) NOT NULL DEFAULT 0,
  `x` float UNSIGNED NOT NULL DEFAULT 0,
  `y` float UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table coordinates for phpMyAdmin PDF output';

-- --------------------------------------------------------

--
-- Table structure for table `pma__table_info`
--

CREATE TABLE `pma__table_info` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `display_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__table_uiprefs`
--

CREATE TABLE `pma__table_uiprefs` (
  `username` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `prefs` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Tables'' UI preferences';

-- --------------------------------------------------------

--
-- Table structure for table `pma__tracking`
--

CREATE TABLE `pma__tracking` (
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `version` int(10) UNSIGNED NOT NULL,
  `date_created` datetime NOT NULL,
  `date_updated` datetime NOT NULL,
  `schema_snapshot` text NOT NULL,
  `schema_sql` text DEFAULT NULL,
  `data_sql` longtext DEFAULT NULL,
  `tracking` set('UPDATE','REPLACE','INSERT','DELETE','TRUNCATE','CREATE DATABASE','ALTER DATABASE','DROP DATABASE','CREATE TABLE','ALTER TABLE','RENAME TABLE','DROP TABLE','CREATE INDEX','DROP INDEX','CREATE VIEW','ALTER VIEW','DROP VIEW') DEFAULT NULL,
  `tracking_active` int(1) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Database changes tracking for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__userconfig`
--

CREATE TABLE `pma__userconfig` (
  `username` varchar(64) NOT NULL,
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `config_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User preferences storage for phpMyAdmin';

--
-- Dumping data for table `pma__userconfig`
--

INSERT INTO `pma__userconfig` (`username`, `timevalue`, `config_data`) VALUES
('root', '2025-07-03 19:59:19', '{\"Console\\/Mode\":\"collapse\"}');

-- --------------------------------------------------------

--
-- Table structure for table `pma__usergroups`
--

CREATE TABLE `pma__usergroups` (
  `usergroup` varchar(64) NOT NULL,
  `tab` varchar(64) NOT NULL,
  `allowed` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User groups with configured menu items';

-- --------------------------------------------------------

--
-- Table structure for table `pma__users`
--

CREATE TABLE `pma__users` (
  `username` varchar(64) NOT NULL,
  `usergroup` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Users and their assignments to user groups';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pma__central_columns`
--
ALTER TABLE `pma__central_columns`
  ADD PRIMARY KEY (`db_name`,`col_name`);

--
-- Indexes for table `pma__column_info`
--
ALTER TABLE `pma__column_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `db_name` (`db_name`,`table_name`,`column_name`);

--
-- Indexes for table `pma__designer_settings`
--
ALTER TABLE `pma__designer_settings`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_user_type_template` (`username`,`export_type`,`template_name`);

--
-- Indexes for table `pma__favorite`
--
ALTER TABLE `pma__favorite`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__history`
--
ALTER TABLE `pma__history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `username` (`username`,`db`,`table`,`timevalue`);

--
-- Indexes for table `pma__navigationhiding`
--
ALTER TABLE `pma__navigationhiding`
  ADD PRIMARY KEY (`username`,`item_name`,`item_type`,`db_name`,`table_name`);

--
-- Indexes for table `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  ADD PRIMARY KEY (`page_nr`),
  ADD KEY `db_name` (`db_name`);

--
-- Indexes for table `pma__recent`
--
ALTER TABLE `pma__recent`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__relation`
--
ALTER TABLE `pma__relation`
  ADD PRIMARY KEY (`master_db`,`master_table`,`master_field`),
  ADD KEY `foreign_field` (`foreign_db`,`foreign_table`);

--
-- Indexes for table `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_savedsearches_username_dbname` (`username`,`db_name`,`search_name`);

--
-- Indexes for table `pma__table_coords`
--
ALTER TABLE `pma__table_coords`
  ADD PRIMARY KEY (`db_name`,`table_name`,`pdf_page_number`);

--
-- Indexes for table `pma__table_info`
--
ALTER TABLE `pma__table_info`
  ADD PRIMARY KEY (`db_name`,`table_name`);

--
-- Indexes for table `pma__table_uiprefs`
--
ALTER TABLE `pma__table_uiprefs`
  ADD PRIMARY KEY (`username`,`db_name`,`table_name`);

--
-- Indexes for table `pma__tracking`
--
ALTER TABLE `pma__tracking`
  ADD PRIMARY KEY (`db_name`,`table_name`,`version`);

--
-- Indexes for table `pma__userconfig`
--
ALTER TABLE `pma__userconfig`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__usergroups`
--
ALTER TABLE `pma__usergroups`
  ADD PRIMARY KEY (`usergroup`,`tab`,`allowed`);

--
-- Indexes for table `pma__users`
--
ALTER TABLE `pma__users`
  ADD PRIMARY KEY (`username`,`usergroup`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__column_info`
--
ALTER TABLE `pma__column_info`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__history`
--
ALTER TABLE `pma__history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  MODIFY `page_nr` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- Database: `test`
--
CREATE DATABASE IF NOT EXISTS `test` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `test`;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
