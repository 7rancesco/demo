<?php

namespace App\Calendar\Web\Form;

use App\Calendar\Domain\Model\EventType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CalendarForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(
                'title',
                TextType::class,
                [
                    'label' => 'Title'
                ]
            )
            ->add(
                'description',
                TextareaType::class,
                [
                    'label' => 'Description'
                ]
            )
            ->add(
                'date',
                DateTimeType::class,
                [
                    'label' => 'Date & Time'
                ]
            )
            ->add(
                'consultant_id',
                NumberType::class,
                [
                    'label' => 'Idx consultant'
                ]
            )
            ->add(
                'office_id',
                NumberType::class,
                [
                    'label' => 'Idx office'
                ]
            )
            ->add(
                'event_type',
                EnumType::class,
                [
                    'label' => 'Event type',
                    'class' => EventType::class,
                ]
            )
            ;
    }

    public function configureOptions(OptionsResolver $resolver):void
    {
        $resolver->setDefaults([
            'data_class' => CalendarDTO::class
        ]);
    }
}