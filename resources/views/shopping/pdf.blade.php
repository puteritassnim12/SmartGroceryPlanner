<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Shopping List </title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            background-color: #f0f8f0;
            margin: 0;
            padding: 20px;
        }
        
        .hijau-container {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(46, 125, 50, 0.1);
            border: 1px solid #c8e6c9;
        }
        
        .hijau-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #4caf50;
        }
        
        .hijau-icon {
            background: #4caf50;
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }
        
        h2 {
            color: #2e7d32;
            margin: 0;
            font-size: 22px;
        }
        
        .recipe-hijau {
            background: #e8f5e9;
            padding: 12px 15px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 4px solid #2e7d32;
        }
        
        .recipe-hijau strong {
            color: #1b5e20;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            border: 1px solid #c8e6c9;
        }
        
        th {
            background: #2e7d32;
            color: white;
            padding: 12px 8px;
            text-align: left;
            font-weight: bold;
        }
        
        th:first-child {
            width: 15%;
            text-align: center;
        }
        
        th:last-child {
            width: 25%;
        }
        
        td {
            padding: 10px 8px;
            border: 1px solid #e8f5e9;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f1f8e9;
        }
        
        tbody tr:hover {
            background-color: #e8f5e9;
        }
        
        .no-col {
            text-align: center;
            color: #388e3c;
            font-weight: bold;
        }
        
        .ingredient-col {
            padding-left: 15px;
        }
        
        .quantity-col {
            color: #1b5e20;
            font-weight: 500;
        }
        
        .hijau-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #c8e6c9;
            color: #4caf50;
            font-size: 11px;
        }
        
        /* Style untuk ikon lama */
        .old-icon {
            display: inline-block;
            margin: 0 3px;
            font-size: 13px;
        }
        
        .old-icon-big {
            font-size: 20px;
        }
    </style>
</head>
<body>
    <div class="hijau-container">
        <div class="hijau-header">
            <div class="hijau-icon"><span class="old-icon-big">☕︎</span></div>
            <div>
                <h2>Shopping List</h2>
                <p style="color: #4caf50; margin: 5px 0 0 0; font-size: 11px;">Ingredient that need for cooking the recipe.</p>
            </div>
        </div>
        
        <div class="recipe-hijau">
            <span class="old-icon">♨</span> <strong>Recipe:</strong> {{ $recipeName }}
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Ingredient</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $i => $item)
                <tr>
                    <td class="no-col">{{ $i + 1 }}</td>
                    <td class="ingredient-col">{{ $item['name'] }}</td>
                    <td class="quantity-col">{{ $item['qty'] ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="hijau-footer">
            <span class="old-icon">✓</span> {{ count($items) }} item 
            <span class="old-icon">☼</span> {{ date('d/m/Y') }} 
            <span class="old-icon">♨</span> Happy cooking!
        </div>
    </div>
</body>
</html>