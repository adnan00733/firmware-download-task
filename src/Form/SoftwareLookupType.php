<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class SoftwareLookupType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('version', TextType::class, [
                'label' => 'Software Version',
                'required' => true,
                'constraints' => [new NotBlank()],
                'attr' => ['placeholder' => 'Your software version*'],
            ])
            ->add('mcuVersion', TextType::class, [
                'label' => 'MCU Version Not Required',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Not Required',
                    'readonly' => true,
                ],
            ])
            ->add('hwVersion', TextType::class, [
                'label' => 'HW Version',
                'required' => true,
                'constraints' => [new NotBlank()],
                'attr' => ['placeholder' => 'Your HW version*'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'csrf_protection' => false,
        ]);
    }
}
