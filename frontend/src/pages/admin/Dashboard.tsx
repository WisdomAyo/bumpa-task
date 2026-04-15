import React from 'react';
import { useQuery } from '@tanstack/react-query';
import { 
  Menu, ChevronDown, User, Grid, Users, CheckCircle, LogOut
} from 'lucide-react';
import { useAuth } from '../../contexts/AuthContext';
import api from '../../lib/axios';

const AdminDashboard = () => {
  const { logout, user: authUser } = useAuth();
  
  const { data: adminData, isLoading } = useQuery({
    queryKey: ['admin', 'achievements'],
    queryFn: async () => {
      const res = await api.get('/admin/users/achievements');
      return res.data;
    },
  });

  const { data: users = [], summary } = adminData || { data: [], summary: {} };

  return (
    <div className="flex bg-[#F9FAFB] min-h-screen font-sans text-gray-900">
      
      {/* Sidebar */}
      <aside className="w-[260px] bg-white border-r border-gray-200 hidden md:flex flex-col h-screen sticky top-0 shrink-0">
        {/* Logo Area */}
        <div className="h-20 flex items-center justify-between px-6 border-b border-gray-100">
          <div className="flex items-center gap-2">
            <img src="/logo.png" alt="Bumpa" className="h-8 w-auto object-contain" />
          </div>
          <button className="p-1.5 rounded-md hover:bg-gray-100 text-gray-500">
            <Menu size={20} />
          </button>
        </div>

        {/* Navigation */}
        <div className="flex-1 overflow-y-auto px-4 py-6 scrollbar-hide">
          <div className="mb-2 px-3 text-xs font-bold text-gray-400 uppercase tracking-wider">
            Quick Access
          </div>
          <nav className="space-y-1">
            <a href="#" className="flex items-center gap-3 px-3 py-2.5 bg-green-50 text-emerald-700 rounded-lg font-bold border-l-4 border-emerald-500">
              <Grid size={18} className="text-emerald-600" />
              Dashboard
            </a>
          </nav>
        </div>
      </aside>

      {/* Main Container */}
      <div className="flex-1 flex flex-col min-w-0">
        
        {/* Header */}
        <header className="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-8 sticky top-0 z-30">
          <div className="flex items-center gap-4">
            <button className="md:hidden p-2 text-gray-500">
              <Menu size={20} />
            </button>
          </div>
          
          <div className="flex items-center gap-5">
            <button onClick={logout} className="flex items-center gap-3">
              <div className="w-9 h-9 bg-gray-200 rounded-full flex items-center justify-center text-gray-500">
                <User size={18} />
              </div>
              <span className="text-sm font-bold text-gray-700 hidden sm:block">{authUser?.name || "Administrator"}</span>
              <ChevronDown size={16} className="text-gray-400 hidden sm:block" />
            </button>
            <div className="h-6 w-px bg-gray-300 hidden sm:block mx-1"></div>
            <button
              onClick={logout}
              className="inline-flex items-center justify-center p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all duration-200 focus:outline-none"
              title="Sign Out"
            >
              <LogOut className="h-5 w-5" />
            </button>
          </div>
        </header>

        {/* Content */}
        <main className="flex-1 p-8 overflow-y-auto w-full max-w-[1200px] mx-auto">
          
          {/* Welcome Area */}
          <div className="flex justify-between items-end mb-8">
            <h1 className="text-2xl font-extrabold text-gray-900 tracking-tight">System Status</h1>
            <div className="flex items-center gap-2 bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-lg text-sm font-bold shadow-sm border border-emerald-100">
              <CheckCircle size={16} />
              Loyalty Module Active
            </div>
          </div>

          <div className="flex flex-col gap-6">
            
            {/* Full Width Column (Main List) */}
            <div className="flex-1 min-w-0 flex flex-col">
              
              {/* Customer Database Card */}
              <div className="bg-white rounded-2xl border border-gray-200 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)] flex-1 flex flex-col overflow-hidden">
                <div className="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-white sticky top-0">
                  <div>
                    <h2 className="text-xl font-bold text-gray-800">Customer Hierarchy & Achievements</h2>
                    <p className="text-sm font-medium text-gray-400 mt-1">Review your loyalty members, their current badge, and total unlocked achievements.</p>
                  </div>
                  <div className="flex gap-2 leading-none">
                    <div className="bg-gray-50 text-gray-700 px-4 py-2 rounded-xl text-sm font-bold border border-gray-100 flex items-center gap-2">
                       <Users size={18} /> {summary?.total_users || 0} Registered Users
                    </div>
                  </div>
                </div>
                
                <div className="overflow-x-auto flex-1">
                  {isLoading ? (
                    <div className="flex items-center justify-center h-64">
                      <div className="animate-spin rounded-full h-8 w-8 border-[3px] border-gray-200 border-t-emerald-600"></div>
                    </div>
                  ) : (
                    <table className="w-full text-left">
                      <thead>
                        <tr className="bg-gray-50/50 text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100">
                          <th className="px-6 py-5">Customer Profile</th>
                          <th className="px-6 py-5">Current Assigned Badge</th>
                          <th className="px-6 py-5 text-center">Total Achievements</th>
                        </tr>
                      </thead>
                      <tbody className="divide-y divide-gray-50">
                        {users.length > 0 ? users.map((user: any) => (
                          <tr key={user.id} className="hover:bg-gray-50/80 transition-colors">
                            <td className="px-6 py-5">
                              <div className="flex items-center gap-4">
                                <div className="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-base shrink-0">
                                  {user.name.charAt(0).toUpperCase()}
                                </div>
                                <div className="min-w-0">
                                  <div className="font-bold text-gray-800 text-sm truncate">{user.name}</div>
                                  <div className="text-xs text-gray-400 font-medium mt-0.5 truncate">{user.email}</div>
                                </div>
                              </div>
                            </td>
                            <td className="px-6 py-5">
                              {user.current_badge ? (
                                <div className="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold border shadow-sm whitespace-nowrap"
                                  style={{ backgroundColor: `${user.current_badge.color}15`, borderColor: `${user.current_badge.color}40`, color: '#374151' }}>
                                  <span className="text-base">{user.current_badge.icon}</span>
                                  {user.current_badge.name}
                                </div>
                              ) : (
                                <span className="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-gray-100 text-gray-500 whitespace-nowrap border border-gray-200">
                                  Starter
                                </span>
                              )}
                            </td>
                            <td className="px-6 py-5 text-center">
                              <span className="inline-flex items-center justify-center bg-gray-100 border border-gray-200 font-bold text-gray-800 text-sm w-8 h-8 rounded-lg">
                                {user.achievements_count || 0}
                              </span>
                            </td>
                          </tr>
                        )) : (
                          <tr>
                            <td colSpan={3} className="px-6 py-20 text-center">
                              <Users size={40} className="mx-auto text-gray-300 mb-4" />
                              <p className="text-gray-500 font-semibold text-base">No customers registered yet.</p>
                              <p className="text-gray-400 text-sm mt-1">Their data will populate here seamlessly once they join.</p>
                            </td>
                          </tr>
                        )}
                      </tbody>
                    </table>
                  )}
                </div>
              </div>
            </div>
          </div>
        </main>
      </div>
    </div>
  );
};

export default AdminDashboard;
