<?php

namespace App\Form;

use App\Model\SoftwareVersion;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SoftwareVersionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'help' => 'Examples: MMI Prime NBT, LCI MMI PRO EVO.',
            ])
            ->add('systemVersion', TextType::class, [
                'label' => 'System version',
                'help' => 'Store the full legacy value, for example v3.3.7.mmipri.b.',
            ])
            ->add('systemVersionAlt', TextType::class, [
                'label' => 'System version alt',
                'help' => 'Usually the same value without the leading v.',
            ])
            ->add('link', TextType::class, [
                'required' => false,
                'help' => 'Optional legacy link field returned by the API.',
            ])
            ->add('st', TextType::class, [
                'required' => false,
                'label' => 'ST download link',
            ])
            ->add('gd', TextType::class, [
                'required' => false,
                'label' => 'GD download link',
            ])
            ->add('latest', CheckboxType::class, [
                'required' => false,
                'help' => 'If checked, customers get the Your system is upto date! message and no download links.',
            ])
            ->add('notes', TextareaType::class, [
                'mapped' => false,
                'required' => false,
                'help' => 'Optional scratchpad for the admin while editing. This field is not saved.',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SoftwareVersion::class,
        ]);
    }
}
