<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Shopping List PDF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f3f3f3;
        }
    </style>
</head>
<body>

<h2>Shopping List</h2>

<p><strong>Recipe:</strong> {{ $recipeName }}</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Ingredient</th>
            <th>Quantity</th>
        </tr>
    </thead>

    <tbody>
        @foreach($shoppingList as $ingredient => $quantity)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $ingredient }}</td>
                <td>{{ $quantity }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
