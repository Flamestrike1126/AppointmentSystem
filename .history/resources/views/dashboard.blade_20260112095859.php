<!-- resources/views/manual_payment_mock.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manual GCash Payment Demo</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7f7; padding: 20px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h2 { color: #333; }
        input, button { padding: 10px; margin-top: 10px; width: 100%; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #28a745; color: white; cursor: pointer; border: none; }
        button:hover { background: #218838; }
        .status { margin-top: 10px; font-weight: bold; }
    </style>
</head>
<body>

<div class="card">
    <h2>Step 1: Book Appointment</h2>
    <label>Your Name:</label>
    <input type="text" id="userName" placeholder="Enter your name">
    <label>Service:</label>
    <input type="text" id="service" placeholder="Service type">
    <button onclick="generateReference()">Book Appointment</button>
    <div class="status" id="bookingStatus"></div>
</div>

<div class="card" id="paymentSection" style="display: none;">
    <h2>Step 2: Payment Instructions</h2>
    <p>Send <strong>₱50</strong> via GCash to:</p>
    <p><strong>GCash Number: 09XXXXXXXXX</strong></p>
    <p>Reference Code: <strong id="refCode"></strong></p>
    <label>Upload Screenshot (optional for mock):</label>
    <input type="file" id="paymentProof">
    <button onclick="submitPayment()">Submit Payment Proof</button>
    <div class="status" id="paymentStatus"></div>
</div>

<div class="card" id="adminSection" style="display: none;">
    <h2>Step 3: Admin Verification</h2>
    <p>Reference Code: <strong id="adminRef"></strong></p>
    <p>User Name: <strong id="adminUser"></strong></p>
    <p>Service: <strong id="adminService"></strong></p>
    <button onclick="confirmPayment()">Confirm Payment</button>
    <div class="status" id="adminStatus"></div>
</div>

<script>
    let appointmentData = {};

    function generateReference() {
        const name = document.getElementById('userName').value.trim();
        const service = document.getElementById('service').value.trim();

        if (!name || !service) {
            alert('Please enter all fields.');
            return;
        }

        // Generate a mock reference code
        const ref = 'APPT-' + new Date().getTime();
        appointmentData = { name, service, reference: ref, status: 'unpaid' };

        document.getElementById('bookingStatus').innerText = `Booking created! Reference: ${ref}`;
        document.getElementById('refCode').innerText = ref;

        // Show payment section
        document.getElementById('paymentSection').style.display = 'block';
    }

    function submitPayment() {
        if (!appointmentData.reference) {
            alert('No appointment booked!');
            return;
        }

        // In mock, we accept any upload
        appointmentData.status = 'pending_verification';
        document.getElementById('paymentStatus').innerText = 'Payment proof submitted. Waiting for admin verification.';

        // Show admin section
        document.getElementById('adminSection').style.display = 'block';
        document.getElementById('adminRef').innerText = appointmentData.reference;
        document.getElementById('adminUser').innerText = appointmentData.name;
        document.getElementById('adminService').innerText = appointmentData.service;
    }

    function confirmPayment() {
        if (appointmentData.status !== 'pending_verification') {
            alert('Payment not submitted yet.');
            return;
        }
        appointmentData.status = 'paid';
        document.getElementById('adminStatus').innerText = 'Payment confirmed! Appointment approved.';
        document.getElementById('paymentStatus').innerText = 'Payment verified by admin.';
    }
</script>

</body>
</html>
