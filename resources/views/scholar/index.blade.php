<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholar Data</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 18px;
            text-align: left;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        table th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Google Scholar Data</h1>

    <div>
        <h2>Author Details</h2>
        <p><strong>Name:</strong> {{ $data['author']['name'] ?? 'N/A' }}</p>
        <p><strong>Affiliations:</strong> {{ $data['author']['affiliations'] ?? 'N/A' }}</p>
        <p><strong>Email:</strong> {{ $data['author']['email'] ?? 'N/A' }}</p>
    </div>

    <div>
        <h2>Citations</h2>
        <table>
            <thead>
                <tr>
                    <th>All Citations</th>
                    <th>Citations Since 2019</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $data['cited_by']['table'][0]['citations']['all'] ?? 'N/A' }}</td>
                    <td>{{ $data['cited_by']['table'][0]['citations']['since_2019'] ?? 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div>
        <h2>Articles</h2>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Authors</th>
                    <th>Year</th>
                    <th>Publication</th>
                    <th>Cited By</th>
                    <th>Link</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($data['articles']))
                    @foreach($data['articles'] as $article)
                        <tr>
                            <td>{{ $article['title'] ?? 'N/A' }}</td>
                            <td>{{ $article['authors'] ?? 'N/A' }}</td>
                            <td>{{ $article['year'] ?? 'N/A' }}</td>
                            <td>{{ $article['publication'] ?? 'N/A' }}</td>
                            <td>{{ $article['cited_by']['value'] ?? 'N/A' }}</td>
                            <td><a href="{{ $article['link'] ?? '#' }}" target="_blank">View</a></td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6">No Articles Available</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</body>
</html>
