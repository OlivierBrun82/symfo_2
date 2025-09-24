<?php

namespace App\Controller;

use App\Entity\Pokemon;
use App\Form\PokemonType;
use App\Repository\PokemonRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PokemonController extends AbstractController
{
    // On tue le pokemon par son id
    #[Route('/pokemon/delete/{id}' , name:'pokemon_delete',methods:['POST'])]
    public function delete($id, Request $request, pokemon $pokemon, EntityManagerInterface $em)
    {
        //dd($pokemon);
        if($this->isCsrfTokenValid('delete' . $id, $request->request->get('_token'))){

            $em->remove($pokemon);
            $em->flush();

            return $this->redirectToRoute('pokemons');
            
        }else{
            dd('token invalid');
    }

    }

        
    // Affiche tous les Pokémons
    #[Route('/pokemon', name:'pokemons', methods:['GET'])]
    public function index(PokemonRepository $PokemonRepo): Response
    {
        
        return $this->render('pokemon/index.html.twig', [
            'pokemons' => $PokemonRepo->FindAll()
            
        ]);
    }

    // Afficher un pokémon par son id
    #[Route ('/pokemon/show/{id}', name:'pokemon_show',methods:['GET'])]
    public function show(PokemonRepository $pokemonRepository,int $id)
    {
        // Affiche en GET le pokemon par son ID
        $pokemon = $pokemonRepository->findOneBy(['id' => $id]);

        return $this->render('pokemon/show.html.twig',[
             'pokemon' => $pokemon

        ]);
    }


    // Ajoute un Pokémon
    #[Route('/pokemon/new' , name:'pokemon_new',methods:['GET' , 'POST'])]
    public function new(Request $request, EntityManagerInterface $em)
    {
        // Je déclare une instance de pokémon
       $pokemon = new Pokemon();

        // la méthode create form permet de récupérer le form a partir du form type
        $formPokemon = $this->createForm(PokemonType::class, $pokemon);

        // Gère la requete
        $formPokemon->handleRequest($request);

        // On vérifi quand les données du formulaire sont envoyé
        if ($formPokemon->isSubmitted() && $formPokemon->isValid()) {
            // traite le formulaire
            $em->persist($pokemon); // prépare la requete
            $em->flush();           // envoie la requete
            return $this->redirectToRoute('pokemons'); // ramène sur la page pokemon
        }

        return $this->render('pokemon/new.html.twig',[
            'formPokemon' => $formPokemon
        ]);
    }


}
