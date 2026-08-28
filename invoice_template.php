<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{INVOICE_NO}}</title>
    <style>
        /* =================================================================== */
        /*    MODERN, PROFESSIONAL & FAST INVOICE TEMPLATE (FOR DOMPDF)
        /* =================================================================== */

        /* --- Global Styles --- */
        body { 
            font-family: Helvetica, Arial, sans-serif; /* Use system-safe fonts for speed and reliability */
            margin: 0;
            padding: 0;
            color: #333333;
            font-size: 11px;
            line-height: 1.6;
        }

        /* --- Main Container --- */
        .invoice-container {
            width: 100%;
            max-width: 800px;
            margin: auto;
            padding: 30px;
        }

        /* --- Header Section --- */
        .header-table {
            width: 100%;
            margin-bottom: 30px;
        }
        .header-table .logo {
            width: 180px;
        }
        .header-table .company-details {
            text-align: right;
            color: #555555;
        }
        .header-table .company-details h2 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
            color: #0056b3; /* Adept Primary Blue */
        }

        /* --- Info Section (Billed To / Course Details) --- */
        .info-table {
            width: 100%;
            margin-bottom: 40px;
        }
        .info-table h3 {
            margin: 0 0 8px 0;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            color: #555555;
            border-bottom: 1px solid #eeeeee;
            padding-bottom: 5px;
        }
        .info-table .invoice-to {
            width: 50%;
        }
        .info-table .course-details {
            width: 50%;
            text-align: right;
        }

        /* --- Items Table --- */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th, .items-table td {
            border-bottom: 1px solid #dddddd;
            padding: 12px;
            text-align: left;
        }
        .items-table thead th {
            background-color: #0d3b4e; /* Adept Dark Blue */
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 2px solid #0056b3;
        }
        .items-table .text-right {
            text-align: right;
        }
        .items-table .item-description small {
            color: #777777;
        }

        /* --- Totals Section --- */
        .totals-section-wrapper {
            width: 100%;
        }
        .totals-table {
            width: 45%;
            float: right; /* Align table to the right */
        }
        .totals-table td {
            padding: 10px 12px;
        }
        .totals-table .label {
            font-weight: bold;
        }
        .totals-table .value {
            text-align: right;
        }
        .totals-table .total-row td {
            font-size: 16px;
            font-weight: bold;
            background-color: #0056b3; /* Adept Primary Blue */
            color: #ffffff;
        }
        
        /* --- Notes & Footer --- */
        .notes-section {
            clear: both; /* Clear float from totals table */
            padding-top: 20px;
        }
        .notes-section h4 {
            font-size: 12px;
            font-weight: bold;
            color: #333333;
            margin: 20px 0 5px 0;
            border-bottom: 1px solid #eeeeee;
            padding-bottom: 5px;
        }
        .invoice-footer {
            text-align: center;
            margin-top: 30px;
            font-size: 10px;
            color: #888888;
            border-top: 1px solid #cccccc;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="invoice-container">

        <!-- Header: Logo and Company Info -->
        <table class="header-table">
            <tr>
                <td>
                    <img src="{{ADEPT_LOGO_BASE64}}" alt="Adept Logo" class="logo">
                </td>
                <td class="company-details">
                    <h2>PROFORMA INVOICE</h2>
                    <strong>Invoice No:</strong> {{INVOICE_NO}}<br>
                    <strong>Date of Issue:</strong> {{DATE_OF_ISSUE}}<br>
                    <strong>Adept Training Center</strong><br>
                     51899 Kimathi Street, Nairobi, Kenya.
                </td>
            </tr>
        </table>

        <!-- Info: Billed To and Course Details -->
        <table class="info-table">
            <tr>
                <td class="invoice-to" valign="top">
                    <h3>INVOICE TO</h3>
                    <p>
                        {{APPLICANT_NAME}}<br>
                        {{ORGANISATION_NAME}}<br>
                        {{INVOICING_EMAIL}}
                    </p>
                </td>
                <td class="course-details" valign="top">
                    <h3>COURSE DETAILS</h3>
                    <p>
                        {{COURSE_NAME}}<br>
                        <strong>Training Center:</strong> {{TRAINING_CENTER}}<br>
                        <strong>Course Dates:</strong> {{SCHEDULE_DETAILS}}
                    </p>
                </td>
            </tr>
        </table>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item Description</th>
                    <th class="text-right">Quantity</th>
                    <th class="text-right">Amount (USD)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="item-description">
                        <!-- THE ONLY CHANGE IS HERE: REMOVED THE UNNECESSARY PHP TAGS -->
                        <strong>{{COURSE_NAME}}</strong><br>
                        <small>Professional training fee.</small>
                    </td>
                    <td class="text-right">{{NUM_INDIVIDUALS}}</td>
                    <td class="text-right">${{SUBTOTAL_FEE}}</td>
                </tr>
            </tbody>
        </table>

        <!-- Totals Section -->
        <div class="totals-section-wrapper">
            <table class="totals-table">
                <tr>
                    <td class="label">Subtotal:</td>
                    <td class="value">${{SUBTOTAL_FEE}}</td>
                </tr>
                <tr>
                    <td class="label">VAT (16%):</td>
                    <td class="value">${{VAT_AMOUNT}}</td>
                </tr>
                <tr class="total-row">
                    <td class="label">TOTAL DUE (USD)</td>
                    <td class="value">${{TOTAL_FEE}}</td>
                </tr>
            </table>
        </div>

        <!-- Notes, Payment Info, and Footer 
        <div class="notes-section">
            <h4>Total in Words</h4>
            <p><strong>{{TOTAL_IN_WORDS}} US Dollars.</strong></p>
            
            <h4>Payment Information</h4>
            <p>
                Please make payments to the account below. Use the invoice number as the payment reference.<br>
                <strong>Bank:</strong> Sidian Bank PLC<br>
                <strong>Account Name:</strong> Adept Training Center<br>
                <strong>Account Number:</strong> [1234567890]
            </p>
        </div>-->

        <div class="invoice-footer">
            <p>Thank you for choosing Adept Training Center for your professional development needs.</p>
            <p>info@adepteliteconsulting.com | www.adepteliteconsulting.com</p>
        </div>
        
    </div>
</body>
</html>