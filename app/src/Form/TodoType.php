<?php

namespace App\Form;

use App\Entity\Todo;
use App\Entity\TodoList;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TodoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', null, [
                'label' => 'Nom de la tache',
            ])
            ->add('importance', ChoiceType::class, [
                'label' => 'Importance',
                'choices' => [
                    'Faible' => Todo::IMPORTANCE_LOW,
                    'Moyenne' => Todo::IMPORTANCE_MEDIUM,
                    'Haute' => Todo::IMPORTANCE_HIGH,
                ],
            ])
            ->add('todoList', EntityType::class, [
                'class' => TodoList::class,
                'choice_label' => 'title',
                'label' => 'Liste',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Todo::class,
        ]);
    }
}
