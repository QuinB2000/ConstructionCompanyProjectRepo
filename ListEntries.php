<?php
    $servername = "127.0.0.1";
    $username = "root";
    $password = "";
    $dbname = "construction";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) 
    {
        die("Connection failed: " . $conn->connect_error);
    }

    echo "<h1>Jobs</h1>";
    $sql = "SELECT * FROM jobs";

    $result = $conn->query($sql);
    echo "<table border='1px solid black'>";
    echo "<thead><tr><th>Address 1</th><th>Address 2</th><th>Suite Number</th><th>City</th><th>State</th><th>Zip Code</th><th></th></tr></thead>";
    echo "<tbody>";
    $count = 0;
    if ($result->num_rows > 0) 
    {
        while($row = $result->fetch_assoc()) 
        {
            echo "<tr data-id='Job" . $count . "'><td data-field='address1'>" . $row["address1"]. "</td><td data-field='address2'>" . $row["address2"]. "</td><td data-field='suiteNum'>" . $row["suiteNum"]. "</td><td data-field='city'>" . $row["city"]. "</td><td data-field='state'>" . $row["US_state"]. "</td><td data-field='zipCode'>" . $row["zipcode"]. '</td><td><button command="show-modal" commandfor="JobDialog'. $count .'">Edit</button></td></tr>';
            echo '<dialog id="JobDialog'. $count .'">
                <form id="JobEditForm'. $count .'">
                <label for="address1" value="'. $row["address1"] .'">Address 1:</label>
                <input type="text" id="address1" name="address1" value="'. $row["address1"] .'" required><br><br>
                <label for="address2">Address 2:</label>
                <input type="text" id="address2" name="address2" value="'. $row["address2"] .'"><br><br>
                <label for="suiteNum">Suite Number:</label>
                <input type="text" id="suiteNum" name="suiteNum" value="'. $row["suiteNum"] .'"><br><br>
                <label for="city">City:</label>
                <input type="text" id="city" name="city" value="'. $row["city"] .'" required><br><br>
                <label for="state">State:</label>
                <input type="text" id="state" name="state" value="'. $row["US_state"] .'" required><br><br>
                <label for="zipCode">Zip Code:</label>
                <input type="number" id="zipCode" name="zipCode" value="'. $row["zipcode"] .'" required><br><br>
                <input type="hidden" name="id" value="'. $row["id"] .'">
                <button type="button" onClick="EditJob('. $count .')">Submit</button>
                </form>
            <button commandfor="JobDialog'. $count .'" command="close">Close</button>
            </dialog>';
        
            $count++;
        }
    }
    echo "</tbody>";
    echo "</table>";

    echo '<button command="show-modal" commandfor="JobDialog">Add Job</button>

    <dialog id="JobDialog">
    <form action="JobEntry.php" method="post">
        <label for="address1">Address 1:</label>
        <input type="text" id="address1" name="address1" required><br><br>
        <label for="address2">Address 2:</label>
        <input type="text" id="address2" name="address2"><br><br>
        <label for="suiteNum">Suite Number:</label>
        <input type="text" id="suiteNum" name="suiteNum"><br><br>
        <label for="city">City:</label>
        <input type="text" id="city" name="city" required><br><br>
        <label for="state">State:</label>
        <input type="text" id="state" name="state" required><br><br>
        <label for="zipCode">Zip Code:</label>
        <input type="number" id="zipCode" name="zipCode" required><br><br>
        <input type="hidden" name="source" value="ListEntries.php">
        <input type="submit" value="Submit">
    </form>
    <button commandfor="JobDialog" command="close">Close</button>
    </dialog>';

    echo "<br><br>";
    echo "<h1>Employees</h1>";

    $count = 0;
    $sql = "SELECT * FROM employees";
    $result = $conn->query($sql);
    echo "<table border='1px solid black'>";
    echo "<thead><tr><th>First Name</th><th>Last Name</th><th>Supervisor</th><th>Address 1</th><th>Address 2</th><th>Suite Number</th><th>City</th><th>State</th><th>Zip Code</th><th></th></tr></thead>";
    echo "<tbody>";
    if ($result->num_rows > 0) 
    {
        while($row = $result->fetch_assoc()) 
        {
            if ($row["isSupervisor"] == 1) 
            {
                $row["isSupervisor"] = "Yes";
            } else 
            {
                $row["isSupervisor"] = "No";
            }
            echo "<tr data-id='Employee" . $count . "'><td data-field='firstName'>" . $row["firstName"]. "</td><td data-field='lastName'>" . $row["lastName"]. "</td><td data-field='isSupervisor'>" . $row["isSupervisor"]. "</td><td data-field='address1'>" . $row["address1"]. "</td><td data-field='address2'>" . $row["address2"]. "</td><td data-field='suiteNum'>" . $row["suiteNum"]. "</td><td data-field='city'>" . $row["city"]. "</td><td data-field='state'>" . $row["US_state"]. "</td><td data-field='zipCode'>" . $row["zipcode"]. "</td><td><button command='show-modal' commandfor='EmployeeDialog". $count ."'>Edit</button></td></tr>";
            echo '<dialog id="EmployeeDialog'. $count .'">
            <form id="EmployeeEditForm'. $count .'">
                <label for="firstName">First Name:</label>
                <input type="text" id="firstName" name="firstName" value="'. $row["firstName"] .'"><br><br>
                <label for="lastName">Last Name:</label>
                <input type="text" id="lastName" name="lastName" value="'. $row["lastName"] .'"><br><br>
                <label for="isSupervisor">Supervisor:</label>
                <input type="checkbox" id="isSupervisor" name="isSupervisor" '. ($row["isSupervisor"] == "Yes" ? "checked" : "") .'><br><br>
                <label for="address1">Address 1:</label>
                <input type="text" id="address1" name="address1"  value="'. $row["address1"] .'"><br><br>
                <label for="address2">Address 2:</label>
                <input type="text" id="address2" name="address2" value="'. $row["address2"] .'"><br><br>
                <label for="suiteNum">Suite Number:</label>
                <input type="text" id="suiteNum" name="suiteNum" value="'. $row["suiteNum"] .'"><br><br>
                <label for="city">City:</label>
                <input type="text" id="city" name="city"  value="'. $row["city"] .'"><br><br>
                <label for="state">State:</label>
                <input type="text" id="state" name="state"  value="'. $row["US_state"] .'"><br><br>
                <label for="zipCode">Zip Code:</label>
                <input type="number" id="zipCode" name="zipCode"  value="'. $row["zipcode"] .'"><br><br>
                <input type="hidden" id="id" name="id" value="'. $row["id"] .'">
                <button onClick="EditEmployee('. $row["id"] .')">Submit</button>
            </form>
            <button commandfor="EmployeeDialog'. $count .'" command="close">Close</button>
            </dialog>';
            
            
            $count++;
        }
    }
    echo "</tbody>";
    echo "</table>";

    echo ' <button command="show-modal" commandfor="EmployeeDialog">Add Employee</button>
        <dialog id="EmployeeDialog">
        <form action="EmployeeEntry.php" method="post">
            <label for="firstName">First Name:</label>
            <input type="text" id="firstName" name="firstName" required><br><br>
            <label for="lastName">Last Name:</label>
            <input type="text" id="lastName" name="lastName" required><br><br>
            <label for="isSupervisor">Supervisor:</label>
            <input type="checkbox" id="isSupervisor" name="isSupervisor"><br><br>
            <label for="address1">Address 1:</label>
            <input type="text" id="address1" name="address1" required><br><br>
            <label for="address2">Address 2:</label>
            <input type="text" id="address2" name="address2"><br><br>
            <label for="suiteNum">Suite Number:</label>
            <input type="text" id="suiteNum" name="suiteNum"><br><br>
            <label for="city">City:</label>
            <input type="text" id="city" name="city" required><br><br>
            <label for="state">State:</label>
            <input type="text" id="state" name="state" required><br><br>
            <label for="zipCode">Zip Code:</label>
            <input type="number" id="zipCode" name="zipCode" required><br><br>
            <input type="hidden" name="source" value="ListEntries.php">
            <input type="submit" value="Submit">
        </form>
        <button commandfor="EmployeeDialog" command="close">Close</button>
        </dialog>';


    echo "<br><br>";
    echo "<h1>Materials</h1>";

    $sql = "SELECT * FROM materials";
    $result = $conn->query($sql);

    $count = 0;

    echo "<table border='1px solid black'>";
    echo "<thead><tr><th>Units</th><th>Quantity</th><th>Material</th><th></th></tr></thead>";
    echo "<tbody>";
    if ($result->num_rows > 0) 
    {
        while($row = $result->fetch_assoc()) 
        {
            echo "<tr data-id='Material" . $row["id"] . "'><td data-field='units'>" . $row["units"]. "</td><td data-field='quantity'>" . $row["quantity"]. "</td><td data-field='material'>" . $row["material"]. "</td><td><button command='show-modal' commandfor='MaterialDialog". $count ."'>Edit</button></td></tr>";
            echo '<dialog id="MaterialDialog'. $count .'">';
            echo "<form action='MaterialEdit.php' method='post'>";
            echo '<label for="units">Unit of measurement:</label>
                <input type="text" id="units" name="units" value="'. $row["units"] .'"><br><br>
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" value="'. $row["quantity"] .'"><br><br>
                <label for="material">Material:</label>
                <input type="text" id="material" name="material" value="'. $row["material"] .'"><br><br>
                <input type="hidden" name="id" value="'. $row["id"] .'">
                <input type="submit" value="Submit">
                </form>
                <button commandfor="MaterialDialog'. $count .'" command="close">Close</button>
                </dialog>';
            $count++;
        }
    }
    echo "</tbody>";
    echo "</table>";

    echo '<button command="show-modal" commandfor="MaterialDialog">Add Material</button>
        <dialog id="MaterialDialog">
        <form action="MaterialEntry.php" method="post">
            <label for="units">Unit of measurement:</label>
            <input type="text" id="units" name="units" required><br><br>
            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" required><br><br>
            <label for="material">Material:</label>
            <input type="text" id="material" name="material" required><br><br>
            <input type="hidden" name="source" value="ListEntries.php">
            <input type="submit" value="Submit">
        </form>
        <button commandfor="MaterialDialog" command="close">Close</button>
        </dialog>';

    echo "<br><br>";
    echo "<h1>Trucks</h1>";

    $sql = "SELECT * FROM trucks";
    $result = $conn->query($sql);
    echo "<table border='1px solid black'>";
    echo "<thead><tr><th>truck_id</th><th>capacity</th><th>License Number</th><th></th></tr></thead>";
    echo "<tbody>";

    $count = 0;

    if ($result->num_rows > 0) 
    {
        while($row = $result->fetch_assoc()) 
        {
            echo "<tr data-id='Truck" . $row["id"] . "'><td data-field='truck_id'>" . $row["truck_id"]. "</td><td data-field='capacity'>" . $row["capacity"]. "</td><td data-field='licenseNumber'>" . $row["licenseNumber"]. "</td><td><button command='show-modal' commandfor='TruckDialog". $count ."'>Edit</button></td></tr>";
            echo '<dialog id="TruckDialog'. $count .'">
                <form action="TruckEdit.php" method="post">
                    <label for="truckID">Truck ID:</label>
                    <input type="number" id="truckID" name="truckID" value="'. $row["truck_id"] .'"><br><br>
                    <label for="truckCapacity">Truck Capacity:</label>
                    <input type="number" id="truckCapacity" name="truckCapacity" value="'. $row["capacity"] .'"><br><br>
                    <label for="LicenseNum">License Number:</label>
                    <input type="text" id="LicenseNum" name="LicenseNum" value="'. $row["licenseNumber"] .'"><br><br>
                    <input type="hidden" name="id" value="'. $row["id"] .'">
                    <input type="submit" value="Submit">
                </form>
                <button commandfor="TruckDialog"'. $count .'" command="close">Close</button>
                </dialog>';
            
                $count++;
        }
    }
    echo "</tbody>";
    echo "</table>";
    echo '<button command="show-modal" commandfor="TruckDialog">Add Truck</button>
        <dialog id="TruckDialog">
        <form action="TruckEntry.php" method="post">
            <label for="truckID">Truck ID:</label>
            <input type="number" id="truckID" name="truckID"><br><br>
            <label for="truckCapacity">Truck Capacity:</label>
            <input type="number" id="truckCapacity" name="truckCapacity"><br><br>
            <label for="LicenseNum">License Number:</label>
            <input type="text" id="LicenseNum" name="LicenseNum"><br><br>
            <input type="hidden" name="source" value="ListEntries.php">
            <input type="submit" value="Submit">
        </form>
        <button commandfor="TruckDialog" command="close">Close</button>
        </dialog>';

    echo "<br><br>";


?>

<script>
    function EditJob(number) {
        //Use dom to get form element and their values

        const form = document.getElementById('JobEditForm' + number);
        
        if (!form) {
            console.error('EditJob: form not found for job ' + number);
            return;
        }


        console.log('Form:', form);
        console.log('Inputs:', Array.from(form.elements, field => ({
            name: field.name,
            value: field.value
        })));


        const getValue = (name) => {
            const field = form.elements.namedItem(name);
            if (!field) {
                console.error('EditJob: missing form control "' + name + '"');
                return null;
            }
            return field.value;
        };

        const id = getValue('id');
        const address1 = getValue('address1');
        const address2 = getValue('address2');
        const suiteNum = getValue('suiteNum');
        const city = getValue('city');
        const state = getValue('state');
        const zipCode = getValue('zipCode');


        const apostrophePattern = /'/;
        const entries = [address1, address2, suiteNum, city, state];
        
        if (entries.some(value => apostrophePattern.test(value))) {
            window.alert("Entries cannot contain apostrophes.");
            return;
        }


        if ([id, address1, address2, suiteNum, city, state, zipCode].some(value => value === null)) {
            return;
        }

        var xhr = new XMLHttpRequest();
        xhr.open("POST", "JobEdit.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                // Handle the response from the server if needed
                console.log(xhr.responseText);
            }
        };
        xhr.onload = function() {
            console.log("JobEdit status:", xhr.status);
            console.log("JobEdit response:", xhr.responseText);
        };
        xhr.onerror = function() {
            console.error("JobEdit request failed to reach the server");
        };

        const searchParams = new URLSearchParams();
        searchParams.append("id", id);
        searchParams.append("address1", address1);
        searchParams.append("address2", address2);
        searchParams.append("suiteNum", suiteNum);
        searchParams.append("city", city);
        searchParams.append("state", state);
        searchParams.append("zipCode", zipCode);
        xhr.send(searchParams.toString());

        const cell = document.querySelector('tr[data-id="Job' + number + '"] td[data-field="address1"]');
        cell.textContent = address1;
        const cell2 = document.querySelector('tr[data-id="Job' + number + '"] td[data-field="address2"]');
        cell2.textContent = address2;
        const cell3 = document.querySelector('tr[data-id="Job' + number + '"] td[data-field="suiteNum"]');
        cell3.textContent = suiteNum;
        const cell4 = document.querySelector('tr[data-id="Job' + number + '"] td[data-field="city"]');
        cell4.textContent = city;
        const cell5 = document.querySelector('tr[data-id="Job' + number + '"] td[data-field="state"]');
        cell5.textContent = state;
        const cell6 = document.querySelector('tr[data-id="Job' + number + '"] td[data-field="zipCode"]');
        cell6.textContent = zipCode;
        
        const dialog = form.closest('dialog');
        if (dialog) {
            dialog.close();
        }
    }

    </script>