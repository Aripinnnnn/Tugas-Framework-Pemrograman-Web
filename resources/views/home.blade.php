<!DOCTYPE html>
<html>
<head>
    <title>{{ $bandInfo['name'] }}</title>
</head>
<body>
    <h1>{{ $bandInfo['name'] }}</h1>
    <p><strong>Origin:</strong> {{ $bandInfo['origin'] }}</p>
    <p><strong>Years Active:</strong> {{ $bandInfo['years_active'] }}</p>

    <h2>Members</h2>
    <ul>
        @foreach($bandInfo['members'] as $member)
            <li>{{ $member }}</li>
        @endforeach
    </ul>

    <h2>Albums</h2>
    <ul>
        @foreach($bandInfo['albums'] as $album)
            <li>{{ $album }}</li>
        @endforeach
    </ul>

    <h2>Achievements</h2>
    <ul>
        @foreach($bandInfo['achievements'] as $achievement)
            <li>{{ $achievement }}</li>
        @endforeach
    </ul>
</body>
</html>
