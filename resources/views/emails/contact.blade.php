<h2>Nouveau message depuis le site Noussouki Travel</h2>

<p><strong>Nom :</strong> {{ $name }}</p>
<p><strong>Email :</strong> {{ $email }}</p>
<p><strong>Téléphone :</strong> {{ $phone }}</p>

@if(!empty($address))
<p><strong>Adresse :</strong> {{ $address }}</p>
@endif

@if(!empty($zip) || !empty($city))
<p><strong>Code postal / Ville :</strong> {{ $zip }} {{ $city }}</p>
@endif

<p><strong>Objet :</strong> {{ $subject }}</p>

<p><strong>Message :</strong><br>{{ $body }}</p>
