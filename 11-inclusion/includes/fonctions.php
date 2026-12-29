<?php

function majuscules(string $texte): string
{
  return mb_strtoupper($texte);
}

function formaterPrix(float $prix)
{
  // À toi : retourne le prix avec une virgule, deux décimales et le signe € (indice : number_format)
  return number_format($prix, 2, ',', ' ') . " €";
}
