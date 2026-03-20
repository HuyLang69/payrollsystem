<h2>Payroll List</h2>

<a href="/payroll/create">Add Payroll</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Salary</th>
        <th>Bonus</th>
        <th>Deductions</th>
        <th>Action</th>
    </tr>

    @foreach($payrolls as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->employee_name }}</td>
        <td>{{ $p->salary }}</td>
        <td>{{ $p->bonus }}</td>
        <td>{{ $p->deductions }}</td>
        <td>
    <a href="/payroll/edit/{{ $p->id }}">Edit</a>
    
    <form action="/payroll/{{ $p->id }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
    </form>
</td>
    </tr>
    @endforeach
</table>