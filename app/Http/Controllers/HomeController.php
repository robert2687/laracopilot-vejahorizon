<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // SaaS platform homepage data
        $platformStats = [
            'total_mvps_built' => '10,247',
            'total_funding_raised' => '$2.5B+',
            'success_rate' => '85%',
            'average_build_time' => '7 days',
            'active_founders' => '12,500+',
            'ai_specialists' => '8 types'
        ];

        $featuredSuccessStories = [
            [
                'founder_name' => 'Sarah Chen',
                'company' => 'HealthTech Startup',
                'industry' => 'Healthcare',
                'funding_raised' => '$2.3M',
                'build_time' => '5 days',
                'description' => 'Turned 50-page healthcare business plan into investor-ready MVP',
                'avatar' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=150&h=150&fit=crop&crop=face'
            ],
            [
                'founder_name' => 'Marcus Johnson',
                'company' => 'FinTech Platform',
                'industry' => 'Financial Technology',
                'users' => '15,000+',
                'build_time' => '6 days',
                'description' => 'Former investment banker with no tech background built successful fintech MVP',
                'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150&h=150&fit=crop&crop=face'
            ],
            [
                'founder_name' => 'Lisa Rodriguez',
                'company' => 'EdTech Startup',
                'industry' => 'Education Technology',
                'funding_raised' => '$1.8M',
                'users' => '25,000 students',
                'description' => 'Education platform serving thousands with 40% monthly growth',
                'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=150&h=150&fit=crop&crop=face'
            ]
        ];

        $aiTeamSpecialists = [
            [
                'name' => 'AI Frontend Designer',
                'specialty' => 'User Interface & Experience',
                'description' => 'Creates stunning, user-friendly interfaces tailored to your target audience'
            ],
            [
                'name' => 'AI Backend Engineer',
                'specialty' => 'Server Architecture & APIs',
                'description' => 'Builds scalable, secure backend systems that grow with your business'
            ],
            [
                'name' => 'AI Product Manager',
                'specialty' => 'Feature Planning & Strategy',
                'description' => 'Prioritizes features and manages development roadmap for maximum impact'
            ],
            [
                'name' => 'AI Database Architect',
                'specialty' => 'Data Structure & Performance',
                'description' => 'Designs efficient data storage and retrieval systems for your MVP'
            ],
            [
                'name' => 'AI DevOps Engineer',
                'specialty' => 'Deployment & Infrastructure',
                'description' => 'Handles cloud deployment, scaling, and monitoring of your application'
            ]
        ];

        $pricingPlans = [
            [
                'name' => 'MVP Starter',
                'price' => 299,
                'period' => 'month',
                'description' => 'Perfect for validating your core idea',
                'features' => [
                    '1 MVP Development',
                    'AI Team (3 specialists)',
                    'Basic Analytics Dashboard',
                    'Cloud Deployment',
                    'Email Support'
                ],
                'popular' => false
            ],
            [
                'name' => 'MVP Professional',
                'price' => 799,
                'period' => 'month',
                'description' => 'For serious founders ready to scale',
                'features' => [
                    '3 MVP Iterations',
                    'AI Team (5 specialists)',
                    'Advanced Analytics & A/B Testing',
                    'Auto-generated Pitch Deck',
                    'Priority Support & Video Calls'
                ],
                'popular' => true
            ],
            [
                'name' => 'MVP Enterprise',
                'price' => 1999,
                'period' => 'month',
                'description' => 'For funded startups and enterprises',
                'features' => [
                    'Unlimited MVP Projects',
                    'Full AI Team (8 specialists)',
                    'Enterprise Analytics Suite',
                    'Custom Integrations',
                    'Dedicated Success Manager'
                ],
                'popular' => false
            ]
        ];

        return view('welcome', compact(
            'platformStats',
            'featuredSuccessStories',
            'aiTeamSpecialists',
            'pricingPlans'
        ));
    }
}