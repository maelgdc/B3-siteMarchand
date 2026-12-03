<?php
require_once __DIR__ . '/vendor/autoload.php';

/**
 * Fonction de hashage du mot de passe
 ** Cette fonction va permettre de retourner la string hashee avec la cle de hashage passee/le poivre
 * @param string $mdp Le mot de passe a hasher
 * @param string $salt Le sel
 * @return array $hashed_mdp Retourne le mot de passe hashe
 */
function hasher_mdp(string $mdp, string $salt): array
{
	$hashed_mdp = hash_hmac(
		'sha256',
		$salt . $mdp,
		$_ENV['hash']
	);
	$hash = password_hash($hashed_mdp, PASSWORD_ARGON2ID);
	return [
		'mdp' => $hash,
		'sel' => $salt
	];
}

/**
 * Fonction de comparaison
 ** Cette fonction va comparer un mot de passe avec un terme deja hashe
 * @param string $mdp Le mot de passe a comparer
 * @param string $hash Le terme deja hashe auquel on va comparer le mdp
 * @param string $salt Le sel
 * @return bool True Si le mot de passe hashe est identique au $hash
 */
function verifier_mdp(string $mdp, string $salt, string $hash): bool
{
	return password_verify(hash_hmac(
		'sha256',
		$salt . $mdp,
		$_ENV['hash']
	), $hash);
}

/**
 * Fonction de chiffrement
 ** Cette fonction va retourner la donnee passee en parametre chiffree avec la cle de chiffrement passee en parametre
 * @param string $donnee La donnee a chiffrer
 * @param string $cle_chiffrement La cle de chiffrement
 * @return string $donnee_chiffre La donnee chiffree
 */
function chiffrer_donnee(?string $donnee, string $cle_chiffrement): ?string
{
	if ($donnee == null) return null;
	$iv = $_ENV['iv'];
	$donnee_chiffre = openssl_encrypt($donnee, 'aes-256-cbc', $cle_chiffrement, OPENSSL_RAW_DATA, $iv);
	return base64_encode($donnee_chiffre);
}

/**
* Fonction de dechiffrement
 ** Cette fonction va dechiffrer la donnee en parametre avec la cle de dechiffrement donnee
 * @param string $donnee_chiffree La donnee a dechiffrer
 * @param string $cle_dechiffrement La cle de dechiffrement
 * @return string $donnee_claire La donnee dechiffree
 */
function dechiffrer_donnee(string $donnee_chiffree, string $cle_dechiffrement): string
{
	$iv = $_ENV['iv'];
	$donnee_claire = openssl_decrypt(base64_decode($donnee_chiffree), 'aes-256-cbc', $cle_dechiffrement, OPENSSL_RAW_DATA, $iv);
	return $donnee_claire;
}
