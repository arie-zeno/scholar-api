<table>
    <thead>
        <tr>
            <th>Judul Artikel</th>
            <th>Penulis</th>
            <th>Publikasi</th>
            <th>Tahun</th>
            <th>Jumlah Sitasi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($allArticles as $article)
            <tr>
                <td>{{ $article['title'] ?? 'N/A' }}</td>
                <td>{{ $article['authors'] ?? 'N/A' }}</td>
                <td>{{ $article['publication'] ?? 'N/A' }}</td>
                <td>{{ $article['year'] ?? 'N/A' }}</td>
                <td>{{ $article['cited_by']['value'] ?? 0 }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="4"><strong>Total Sitasi</strong></td>
            <td><strong>{{ $totalCitations }}</strong></td>
        </tr>
    </tbody>
</table>
