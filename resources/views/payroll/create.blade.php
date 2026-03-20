<h2>Add Payroll</h2>

<form action="/payroll/store" method="POST">
    @csrf  <!-- ✅ Fixed! -->

    Employee Name
    <input type="text" name="employee_name" required><br><br>

    Salary
    <input type="number" name="salary" required><br><br>

    Bonus
    <input type="number" name="bonus" value="0"><br><br>

    Deduction
    <input type="number" name="deductions" value="0"><br><br>  <!-- ✅ Fixed! -->

    <button type="submit">Save</button>
    
</form>