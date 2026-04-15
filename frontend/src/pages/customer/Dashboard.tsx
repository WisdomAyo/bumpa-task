import { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { motion, AnimatePresence } from 'framer-motion';
import { Trophy, Star, Gift, LogOut, CheckCircle2, Ticket, TrendingUp, Bell, ChevronRight, Activity } from 'lucide-react';
import { useAuth } from '../../contexts/AuthContext';
import api from '../../lib/axios';

const CustomerDashboard = () => {
  const { user, logout } = useAuth();
  const queryClient = useQueryClient();
  const [purchaseAmount, setPurchaseAmount] = useState<string>('');
  const [unlockedToast, setUnlockedToast] = useState<any>(null);

  const { data: loyaltyData, isLoading } = useQuery({
    queryKey: ['loyalty', user?.id],
    queryFn: async () => {
      const res = await api.get(`/users/${user?.id}/achievements`);
      return res.data;
    },
  });

  const purchaseMutation = useMutation({
    mutationFn: async (amount: number) => {
      const res = await api.post('/purchases', { amount });
      return res.data;
    },
    onSuccess: (data: any) => {
      queryClient.invalidateQueries({ queryKey: ['loyalty', user?.id] });
      setPurchaseAmount('');
      setUnlockedToast({ message: `Transaction verified! Earned ${data.purchase.amount} points.` });
      setTimeout(() => setUnlockedToast(null), 5000);
    },
  });

  const handlePurchase = (e: React.FormEvent) => {
    e.preventDefault();
    const amount = parseInt(purchaseAmount);
    if (!isNaN(amount) && amount > 0) {
      purchaseMutation.mutate(amount);
    }
  };

  if (isLoading) return (
    <div className="min-h-screen flex items-center justify-center bg-zinc-50">
      <div className="flex flex-col items-center gap-4">
        <div className="animate-spin rounded-full h-12 w-12 border-[3px] border-zinc-200 border-t-emerald-600"></div>
        <p className="text-sm font-medium text-zinc-500 animate-pulse">Loading workspace...</p>
      </div>
    </div>
  );

  const { current_badge, achievements, next_badge, user: userData } = loyaltyData || {};

  return (
    <div className="min-h-screen bg-[#fafafa] font-sans selection:bg-emerald-200/50">
      
      {/* Sleek Top Navbar */}
      <nav className="sticky top-0 z-50 bg-white/70 backdrop-blur-xl border-b border-zinc-200/50 transition-all">
        <div className="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex justify-between items-center h-20">
            <motion.div 
              initial={{ opacity: 0, x: -20 }}
              animate={{ opacity: 1, x: 0 }}
              className="flex items-center"
            >
              <img src="/logo.png" alt="Bumpa" className="h-8 w-auto object-contain" />
            </motion.div>
            
            <motion.div 
              initial={{ opacity: 0, x: 20 }}
              animate={{ opacity: 1, x: 0 }}
              className="flex items-center gap-6"
            >
              <button className="relative p-2 text-zinc-400 hover:text-zinc-600 transition-colors rounded-full hover:bg-zinc-100">
                <Bell className="h-5 w-5" />
                <span className="absolute top-2 right-2 block h-1.5 w-1.5 rounded-full bg-emerald-500 ring-2 ring-white" />
              </button>
              
              <div className="hidden sm:flex items-center gap-4 pl-6 border-l border-zinc-200">
                <div className="text-right">
                  <p className="text-sm font-semibold text-zinc-900 tracking-tight">{user?.name}</p>
                  <p className="text-xs font-medium text-zinc-500">{current_badge?.name || 'Starter'} Member</p>
                </div>
                <div className="h-10 w-10 rounded-full bg-zinc-100 flex items-center justify-center text-zinc-600 font-bold border border-zinc-200 shadow-sm relative overflow-hidden group hover:border-emerald-200 transition-colors">
                  {user?.name.charAt(0).toUpperCase()}
                </div>
              </div>
              
              <button
                onClick={logout}
                className="inline-flex items-center justify-center p-2 text-zinc-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all duration-200 focus:outline-none"
                title="Sign Out"
              >
                <LogOut className="h-5 w-5" />
              </button>
            </motion.div>
          </div>
        </div>
      </nav>

      <main className="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
        
        {/* Superior Overview Header */}
        <motion.div 
          initial={{ opacity: 0, y: 10 }}
          animate={{ opacity: 1, y: 0 }}
          className="flex flex-col md:flex-row md:items-end justify-between gap-6"
        >
          <div>
            <h1 className="text-4xl font-extrabold text-zinc-900 tracking-tight">Overview</h1>
            <p className="mt-2 text-base text-zinc-500 font-medium">Monitor your loyalty status and claim active rewards.</p>
          </div>
        </motion.div>

        {/* Premium Core Metrics */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
          
          {/* Deep Immersive Identity Card */}
          <motion.div 
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ delay: 0.1 }}
            className="lg:col-span-4 rounded-3xl bg-zinc-950 p-8 relative overflow-hidden border border-zinc-800/50 shadow-2xl flex flex-col justify-between group"
          >
            {/* Elegant Glows */}
            <div className="absolute top-0 right-0 -m-32 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl group-hover:bg-emerald-500/20 transition-all duration-700" />
            <div className="absolute bottom-0 left-0 -m-32 w-64 h-64 bg-teal-500/10 rounded-full blur-3xl group-hover:bg-teal-500/20 transition-all duration-700" />
            
            <div className="relative z-10">
              <div className="flex justify-between items-start mb-10">
                <div>
                  <p className="text-xs font-bold text-zinc-500 uppercase tracking-widest mb-2">Current Tier</p>
                  <h2 className="text-3xl font-extrabold text-white flex items-center gap-3">
                    <span className="text-3xl drop-shadow-md">{current_badge?.icon || '🌱'}</span>
                    {current_badge?.name || 'Starter'}
                  </h2>
                </div>
                <div 
                  className="w-12 h-12 rounded-2xl flex items-center justify-center bg-white/5 border border-white/10 backdrop-blur-md"
                >
                  <Trophy className="w-5 h-5 text-zinc-300" />
                </div>
              </div>

              <div className="space-y-8">
                <div>
                  <p className="text-xs font-bold text-zinc-500 uppercase tracking-widest mb-2">Active Balance</p>
                  <p className="text-5xl font-black tracking-tight bg-clip-text text-transparent bg-gradient-to-br from-emerald-400 to-teal-200">
                    {userData?.loyalty_points.toLocaleString()}
                  </p>
                </div>
                <div className="pt-6 border-t border-white/10">
                  <p className="text-xs font-bold text-zinc-500 uppercase tracking-widest mb-2">Lifetime Volume</p>
                  <p className="text-2xl font-bold text-zinc-200 flex items-center gap-2 tracking-tight">
                    ₦{Number(userData?.total_spent).toLocaleString()}
                    <TrendingUp className="w-5 h-5 text-emerald-400/80" />
                  </p>
                </div>
              </div>
            </div>
          </motion.div>

          {/* Level Progression Interface */}
          <motion.div 
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ delay: 0.2 }}
            className="lg:col-span-8 bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-zinc-200 p-8 relative overflow-hidden flex flex-col justify-between"
          >
            <div className="relative z-10 flex items-center gap-4 mb-4">
              <div className="p-3 bg-zinc-50 rounded-2xl border border-zinc-100">
                <Star className="h-6 w-6 text-zinc-700" />
              </div>
              <div>
                <h3 className="text-xl font-bold tracking-tight text-zinc-900">Rank Progression</h3>
                <p className="text-zinc-500 text-sm font-medium mt-0.5">
                  Complete achievements to ascend ranks and multiply your rewards.
                </p>
              </div>
            </div>
            
            <div className="mt-8 relative z-10 bg-zinc-50/80 p-8 rounded-3xl border border-zinc-100">
              {next_badge ? (
                <div>
                  <div className="flex justify-between items-end mb-5">
                    <span className="text-sm font-bold text-zinc-900 uppercase tracking-wider">Next: {next_badge.name}</span>
                    <span className="text-sm font-extrabold text-emerald-600">
                      {achievements.length} <span className="text-zinc-400 mx-0.5 font-medium">/</span> {achievements.length + next_badge.achievements_needed}
                    </span>
                  </div>
                  <div className="w-full bg-zinc-200/60 rounded-full h-3 overflow-hidden relative shadow-inner">
                    <motion.div 
                      key={achievements.length}
                      initial={{ width: 0 }}
                      animate={{ width: `${(achievements.length / (achievements.length + next_badge.achievements_needed)) * 100}%` }}
                      transition={{ duration: 1.5, ease: "easeOut" }}
                      className="h-full rounded-full bg-emerald-500 relative"
                    >
                      <div className="absolute inset-0 bg-white/20 w-full animate-[pulse_2s_ease-in-out_infinite]"></div>
                    </motion.div>
                  </div>
                  <div className="flex items-center justify-between mt-5">
                    <p className="text-sm text-zinc-500 font-medium flex items-center gap-2">
                      <Ticket className="w-4 h-4 text-zinc-400" />
                      {next_badge.achievements_needed} milestone{next_badge.achievements_needed > 1 ? 's' : ''} remaining
                    </p>
                    <button className="text-sm font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1 transition-colors">
                      View criteria <ChevronRight className="w-4 h-4" />
                    </button>
                  </div>
                </div>
              ) : (
                <div className="flex items-center gap-5 my-2">
                  <div className="h-16 w-16 rounded-2xl bg-gradient-to-tr from-amber-400 to-orange-500 p-0.5 shadow-lg shadow-amber-500/20">
                    <div className="w-full h-full bg-white rounded-[14px] flex items-center justify-center">
                      <Trophy className="h-8 w-8 text-amber-500" />
                    </div>
                  </div>
                  <div>
                    <h4 className="font-extrabold text-xl text-zinc-900 tracking-tight mb-1">Apex Status Achieved</h4>
                    <p className="text-sm font-medium text-zinc-500">You are at the highest possible tier. All multipliers active.</p>
                  </div>
                </div>
              )}
            </div>
          </motion.div>
        </div>

        {/* Minimal Simulator Section */}
        <motion.div 
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ delay: 0.3 }}
          className="bg-zinc-900 rounded-3xl border border-zinc-800 p-2 pl-8 flex flex-col md:flex-row items-center gap-6 md:gap-10 shadow-xl relative overflow-hidden"
        >
          <div className="absolute top-0 right-1/4 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl" />
          
          <div className="flex-1 py-6 z-10">
            <h3 className="text-lg font-bold text-white flex items-center gap-2.5 mb-1.5 tracking-tight">
              Test Transaction Simulator
            </h3>
            <p className="text-sm font-medium text-zinc-400">
              Input a value to simulate a checkout and track live updates.
            </p>
          </div>
          
          <form onSubmit={handlePurchase} className="flex-1 w-full flex flex-col sm:flex-row gap-2.5 z-10 p-4 md:p-6 bg-zinc-950/50 rounded-2xl md:rounded-[1.5rem] border border-zinc-800/80">
            <div className="relative flex-1">
              <div className="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <span className="text-zinc-500 font-bold">₦</span>
              </div>
              <input
                type="number"
                min="1"
                required
                className="w-full pl-9 pr-4 py-3.5 bg-zinc-900 border border-zinc-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all placeholder-zinc-600 font-bold text-white shadow-inner"
                placeholder="0.00"
                value={purchaseAmount}
                onChange={(e) => setPurchaseAmount(e.target.value)}
              />
            </div>
            <motion.button
              whileHover={{ scale: 1.02 }}
              whileTap={{ scale: 0.98 }}
              type="submit"
              disabled={purchaseMutation.isPending}
              className="py-3.5 px-8 font-bold rounded-xl text-zinc-900 bg-emerald-400 hover:bg-emerald-300 focus:outline-none transition-colors shadow-[0_0_20px_rgba(52,211,153,0.3)] disabled:opacity-50 whitespace-nowrap min-w-[140px]"
            >
              {purchaseMutation.isPending ? 'Processing...' : 'Simulate'}
            </motion.button>
          </form>
        </motion.div>

        {/* Clean Milestones Grid */}
        <motion.div 
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ delay: 0.4 }}
          className="pt-4"
        >
          <div className="flex items-center justify-between mb-8">
            <h3 className="text-2xl font-bold tracking-tight text-zinc-900">Unlocked Milestones</h3>
            <span className="text-sm font-bold bg-zinc-100 text-zinc-600 px-4 py-1.5 rounded-full border border-zinc-200">
              {achievements?.length || 0} Total
            </span>
          </div>

          {achievements?.length > 0 ? (
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              <AnimatePresence>
                {achievements.map((achievement: any, idx: number) => (
                  <motion.div
                    key={achievement.id}
                    initial={{ opacity: 0, scale: 0.96 }}
                    animate={{ opacity: 1, scale: 1 }}
                    transition={{ delay: idx * 0.05, duration: 0.4, ease: "easeOut" }}
                    className="bg-white rounded-[1.5rem] shadow-[0_4px_20px_rgb(0,0,0,0.03)] border border-zinc-100 p-7 transition-all hover:shadow-[0_8px_30px_rgb(0,0,0,0.06)] hover:-translate-y-1 relative group"
                  >
                    <div className="flex items-start gap-5">
                      <div className="flex-shrink-0 mt-0.5">
                        <div className="w-12 h-12 flex items-center justify-center bg-zinc-50 rounded-2xl border border-zinc-100 text-emerald-500 group-hover:bg-emerald-50 group-hover:border-emerald-100 transition-colors">
                          <CheckCircle2 className="h-6 w-6" />
                        </div>
                      </div>
                      <div className="flex-1">
                        <h4 className="text-lg font-bold text-zinc-900 tracking-tight leading-snug">{achievement.name}</h4>
                        <p className="text-sm text-zinc-500 mt-1.5 leading-relaxed font-medium">{achievement.description}</p>
                        <div className="mt-6 pt-5 border-t border-zinc-100 flex items-center justify-between">
                          <span className="inline-flex items-center text-xs font-bold text-emerald-600 tracking-wide">
                            <Star className="w-3.5 h-3.5 mr-1.5 fill-emerald-600" />
                            +{achievement.points_reward} PTS
                          </span>
                          <span className="text-[11px] font-bold tracking-wider uppercase text-zinc-400">
                            {new Date(achievement.unlocked_at).toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' })}
                          </span>
                        </div>
                      </div>
                    </div>
                  </motion.div>
                ))}
              </AnimatePresence>
            </div>
          ) : (
            <div className="bg-white rounded-3xl border border-zinc-200 p-16 text-center shadow-sm">
              <div className="w-20 h-20 bg-zinc-50 rounded-3xl flex items-center justify-center mx-auto mb-6 border border-zinc-100 shadow-inner">
                <Gift className="h-8 w-8 text-zinc-300" />
              </div>
              <h3 className="text-xl font-bold text-zinc-900 mb-2 tracking-tight">Your legacy starts now</h3>
              <p className="text-sm text-zinc-500 max-w-md mx-auto font-medium leading-relaxed">
                Complete your first transaction to unlock unique milestones, gather points, and level up your ranking.
              </p>
            </div>
          )}
        </motion.div>
      </main>

      {/* Floating Success Toast */}
      <AnimatePresence>
        {unlockedToast && (
          <motion.div
            initial={{ opacity: 0, y: 50, scale: 0.9 }}
            animate={{ opacity: 1, y: 0, scale: 1 }}
            exit={{ opacity: 0, scale: 0.9, transition: { duration: 0.2 } }}
            className="fixed bottom-8 right-8 bg-zinc-900 text-white px-5 py-3.5 rounded-2xl shadow-2xl flex items-center gap-3.5 z-50 border border-zinc-800"
          >
            <div className="bg-emerald-500/20 p-1.5 rounded-xl text-emerald-400">
              <CheckCircle2 className="h-5 w-5" />
            </div>
            <span className="font-semibold text-sm tracking-wide">{unlockedToast.message}</span>
          </motion.div>
        )}
      </AnimatePresence>
    </div>
  );
};

export default CustomerDashboard;
